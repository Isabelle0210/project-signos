# Projeto Signos

Aplicacao web simples em PHP para descobrir o signo do usuario a partir da data de nascimento.

## Sobre o projeto

A pagina inicial exibe um formulario com campo de data.
Ao enviar, a aplicacao:

- recebe a data via `POST`
- converte a data para o formato mes/dia
- le os intervalos de signos no arquivo XML
- identifica o signo correspondente
- mostra nome e descricao do signo

## Tecnologias utilizadas

- PHP 8+
- XML (`SimpleXML`)
- Bootstrap 5 (via CDN)
- XAMPP (Apache + PHP)

## Estrutura do projeto

```text
project/
|-- index.php
|-- show_zodiac_sign.php
|-- signos.xml
|-- layouts/
|   `-- header.php
```

## Como rodar com XAMPP

### 1. Coloque o projeto no diretorio do servidor

Certifique-se de que a pasta esteja neste caminho:

```text
C:\xampp\htdocs\project
```

### 2. Inicie o Apache no XAMPP

- Abra o painel do XAMPP.
- Clique em **Start** no modulo **Apache**.
- Aguarde o status ficar em verde.

### 3. Acesse no navegador

Abra:

```text
http://localhost/project/
```

A aplicacao vai abrir em `index.php`.

## Como usar

1. Informe a data de nascimento no formulario.
2. Clique em **Ver meu signo**.
3. Veja o resultado na pagina seguinte.

## Possiveis problemas

- **Erro ao carregar XML**:
  verifique se o arquivo `signos.xml` existe e esta no mesmo nivel de `show_zodiac_sign.php`.
- **Pagina nao abre em localhost**:
  confirme se o Apache esta iniciado no XAMPP.
- **Porta 80 ocupada**:
  ajuste a porta do Apache no XAMPP e acesse com a porta configurada (ex.: `http://localhost:8080/project/`).

## Melhorias futuras

- validar mensagens com acentuacao UTF-8
- adicionar testes para as funcoes de conversao de data
- incluir tratamento visual mais detalhado para erros de entrada
