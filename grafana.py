from fastapi import FastAPI, Query, HTTPException
from pymongo import MongoClient
from bson.json_util import dumps
from bson import ObjectId
import json

app = FastAPI()

MONGO_URI = ""
DATABASE = "iot_monitoring"

client = MongoClient(MONGO_URI)
db = client[DATABASE]

def serialize_mongo(data):
    """Converte documentos MongoDB para JSON real"""
    return json.loads(dumps(data))

@app.get("/")
def root():
    return {"status": "API online", "collections": ["readings", "devices", "locations", "lanes"]}

@app.get("/analytics/accidents_by_location")
def accidents_by_location():
    pipeline = [
        {"$match": {"incident_type": "accident"}},
        {"$group": {
            "_id": "$metadata.location_ref",
            "count": {"$sum": 1}
        }},
        {"$sort": {"_id": 1}}
    ]

    results = list(db["readings"].aggregate(pipeline))
    return {"data": serialize_mongo(results)}

@app.get("/analytics/incidents_by_type")
def incidents_by_type():
    pipeline = [
        {"$match": {"reading_type": "incident_report"}},
        {"$group": {
            "_id": "$incident_type",
            "count": {"$sum": 1}
        }},
        {"$sort": {"_id": 1}}
    ]

    results = list(db["readings"].aggregate(pipeline))
    return {"data": serialize_mongo(results)}

@app.get("/analytics/traffic_light_readings")
def traffic_light_readings(device_id: str = "SEM-001-01"):
    pipeline = [
        {"$match": {"device_id": device_id}},

        {
            "$lookup": {
                "from": "devices",
                "let": {"semaforoLane": "$lane_ref"},
                "pipeline": [
                    {
                        "$match": {
                            "$expr": {
                                "$and": [
                                    {"$eq": ["$device_type", "traffic_sensor"]},
                                    {"$eq": ["$lane_ref", "$$semaforoLane"]}
                                ]
                            }
                        }
                    }
                ],
                "as": "traffic_sensor"
            }
        },

        {"$unwind": "$traffic_sensor"},

        {
            "$project": {
                "_id": 0,
                "traffic_light_id": "$device_id",
                "traffic_sensor_id": "$traffic_sensor.device_id"
            }
        },

        {
            "$lookup": {
                "from": "readings",
                "localField": "traffic_sensor_id",
                "foreignField": "metadata.device_ref",
                "as": "reading"
            }
        },

        {"$unwind": "$reading"},

        {
            "$project": {
                "traffic_light_id": 1,
                "traffic_sensor_id": 1,
                "timestamp": "$reading.timestamp",
                "count": "$reading.count",
                "avg_speed_kph": "$reading.avg_speed_kph"
            }
        },

        {"$sort": {"timestamp": 1}}
    ]

    results = list(db["devices"].aggregate(pipeline))
    return {"data": serialize_mongo(results)}

@app.get("/analytics/speed-data")
async def get_speed_data_categorized(device_id: str = "TRS-001-01"):

    pipeline = [
        {"$match": {"metadata.device_ref": device_id}},
        {"$sort": {"timestamp": 1}}
    ]

    data = list(db["readings"].aggregate(pipeline))
    data = serialize_mongo(data)

    result = []
    for d in data:
        avg = d.get("avg_speed_kph", 0)
        threshold = d.get("velocity_threshold_kph", 0)
        half = threshold / 2

        if avg > threshold:
            category = "red"
        elif avg < half:
            category = "blue"
        else:
            category = "green"

        result.append({
            "timestamp": d["timestamp"],
            "avg_speed_kph": avg,
            "velocity_threshold_kph": threshold,
            "half_threshold": half,
            "category": category
        })

    return {"speed_series": result}


