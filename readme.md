# 🏍️ Concessionária de Motos - CRUD em PHP Puro

Este é um projeto de estudo simples que implementa um **CRUD** (Create, Read, Update, Delete) para gerenciar um pequeno estoque de motos.

O objetivo deste projeto é demonstrar os fundamentos do PHP procedural, a interação com um banco de dados MySQL usando **PDO** (PHP Data Objects) e a construção de uma interface web básica apenas com **HTML e CSS puros**, sem o uso de frameworks.

---

## 🚀 Tecnologias Utilizadas

* **PHP:** Linguagem de backend para processar a lógica do servidor.
* **MySQL:** Banco de dados relacional para armazenar os dados das motos.
* **PDO (PHP Data Objects):** Extensão do PHP para acesso seguro ao banco de dados, prevenindo SQL Injection.
* **HTML5:** Linguagem de marcação para a estrutura das páginas.
* **CSS3:** Linguagem de estilização para o design da interface (usando Grid Layout).

---

## 📋 Pré-requisitos

Para executar este projeto localmente, você precisará de um ambiente de servidor local. Recomenda-se o uso de um pacote como:

* [XAMPP](https://www.apachefriends.org/pt_br/index.html) (Windows, macOS, Linux)
* [MAMP](https://www.mamp.info/en/downloads/) (macOS)
* [WAMP](https://www.wampserver.com/en/) (Windows)

Este guia assume que você está usando o **XAMPP**.

---

## 🛠️ Instalação e Execução

Siga estes passos para configurar e rodar o projeto.

### 1. Configuração do Banco de Dados

1.  Inicie os módulos **Apache** e **MySQL** no seu painel de controle do XAMPP.
2.  Abra seu navegador e acesse o **phpMyAdmin** (normalmente em `http://localhost/phpmyadmin`).
3.  Clique na aba "SQL".
4.  Copie e cole o código SQL abaixo e clique em "Executar" para criar o banco de dados e a tabela:

```sql
-- 1. Cria o banco de dados
CREATE DATABASE concessionaria;

-- 2. Seleciona o banco de dados recém-criado
USE concessionaria;

-- 3. Cria a tabela 'motos'
CREATE TABLE motos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marca VARCHAR(100) NOT NULL,
    modelo VARCHAR(100) NOT NULL,
    ano INT(4) NOT NULL,
    preco DECIMAL(10, 2) NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);