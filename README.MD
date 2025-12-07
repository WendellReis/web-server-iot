# Servidor Web para Solução IoT

## Passos para a instalação

- Instalar apache2
- Instalar o composer:

```
sudo apt update
sudo apt install apache2 composer -y
```

- Criar diretório /var/www/html/server

```
sudo chown -R $USER:$USER /var/www/html/server
sudo chmod -R 755 /var/www/html/server
cd server
composer require mongodb/mongodb
```