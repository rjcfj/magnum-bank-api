<p align="center">
<a href="https://laravel.com" target="_blank">
<img src="https://is1-ssl.mzstatic.com/image/thumb/Purple211/v4/29/ee/95/29ee957b-77ef-c7cb-c5ab-e4815e9354f8/icon_default-0-0-1x_U007emarketing-0-8-0-85-220.png/512x512bb.jpg" width="200" alt="magnum-bank">
</a>
</p>

# Magnum Bank - Backend API

[![PHP](https://img.shields.io/badge/PHP-8.3-blue)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-12-red)](https://laravel.com/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-orange)](https://www.mysql.com/)
[![Redis](https://img.shields.io/badge/Redis-7.2-yellow)](https://redis.io/)
[![Docker](https://img.shields.io/badge/Docker-20%2B-lightblue)](https://www.docker.com/)

**Desafio Backend** - API desenvolvida em Laravel para gerenciamento de Marcas e Veículos.

---

## Ambiente

| Componente | Versão |
|------------|--------|
| PHP        | 8.3    |
| Laravel    | 12     |
| MySQL      | 8.0    |
| Redis      | 7.2    |
| Docker     | 20+    |

---

## Setup do Projeto

### 1. Clonar o repositório

```bash
git clone https://github.com/rjcfj/magnum-bank.git -b main
cd magnum-bank
```

### 2. Iniciar Docker

```bash
docker compose up -d --build
```

> Sobe serviços PHP, MySQL e Redis em background.

### 3. Acessar servidor Laravel

```
http://localhost:8001
```

---

## 🔑 Autenticação

- Para endpoints protegidos, use o header:

```
Authorization: Bearer <token>
```

- O token é obtido via endpoint `/api/login`.

---

## 📦 Endpoints da API

### 1. Carga Inicial

| Método | Endpoint | Auth | Descrição |
|--------|----------|------|-----------|
| POST   | `/api/carga-inicial` | Não | Popula a base inicial de Marcas e Veículos |

**Exemplo de Request (cURL):**

```bash
curl -X POST http://localhost:8001/api/carga-inicial
```

---

### 2. Login

| Método | Endpoint | Auth | Descrição |
|--------|----------|------|-----------|
| POST   | `/api/login` | Não | Retorna token JWT |

**Request Body:**

```json
{
    "email": "admin@exemplo.com",
    "password": "senha123"
}
```

**Response Exemplo:**

```json
{
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
}
```

---

### 3. Listar Marcas

| Método | Endpoint | Auth | Descrição |
|--------|----------|------|-----------|
| GET    | `/api/marcas` | Sim | Lista todas as marcas disponíveis |

**Response Exemplo:**

```json
[
    {"codigo": 1, "nome": "Fiat"},
    {"codigo": 2, "nome": "Ford"}
]
```

---

### 4. Listar Veículos de uma Marca

| Método | Endpoint | Auth | Descrição |
|--------|----------|------|-----------|
| GET    | `/api/marcas/:codigo/veiculos` | Sim | Lista veículos da marca especificada |

**Parâmetros:**

- `:codigo` → código da marca

**Response Exemplo:**

```json
[
    {"codigo": 101, "modelo": "Fusca", "observacoes": "Motor 1.6"},
    {"codigo": 102, "modelo": "Palio", "observacoes": "Motor 1.0"}
]
```

---

### 5. Atualizar Veículo

| Método | Endpoint | Auth | Descrição |
|--------|----------|------|-----------|
| PUT    | `/api/veiculos/:codigo` | Sim | Atualiza os dados de um veículo |

**Request Body:**

```json
{
    "modelo": "Farrai 420",
    "observacoes": "6.1 1000CV"
}
```

**Response Exemplo:**

```json
{
    "success": true,
    "message": "Veículo atualizado com sucesso."
}
```

---

## 📝 Dicas e Boas Práticas

- Utilize Postman ou Insomnia para testar a API rapidamente.  
- Certifique-se de usar o token JWT nos endpoints protegidos.

---

## 📂 Links Úteis

- [Laravel Documentation](https://laravel.com/docs)  
- [Docker Documentation](https://docs.docker.com/)  
- [Postman](https://www.postman.com/)
- [Insomnia](https://insomnia.rest/)