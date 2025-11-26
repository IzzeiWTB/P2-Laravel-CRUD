# Laravel + Docker + MySQL + CRUD de Categorias (Pronto pra Rodar)

## Pré-requisitos

- Docker
- Docker Compose
- Conexão com a internet (para o Docker baixar o Laravel na primeira vez)

## Como rodar

Na pasta onde está o arquivo `docker-compose.yml`, execute:

```bash
docker-compose up -d --build
```

Isso vai:

- Baixar a imagem do PHP
- Baixar o Composer
- Criar um projeto Laravel dentro do container (`composer create-project laravel/laravel .`)
- Copiar os arquivos de CRUD de Categorias (models, controllers, rotas, views, migration)
- Subir o MySQL e o phpMyAdmin

Depois que os containers estiverem de pé, rode as migrations dentro do container da aplicação:

```bash
docker exec -it laravel_app bash
php artisan migrate
```

Agora é só acessar:

- Aplicação: http://localhost:8000
- CRUD de categorias: http://localhost:8000/categorias
- phpMyAdmin: http://localhost:8080

## Importante

O código PHP do CRUD (model, controller, rotas, views, migration) está dentro da pasta `app/src/`.

Durante o build, esses arquivos são copiados para dentro do projeto Laravel no container.
