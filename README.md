# Saúde para todos (SUS)

Site de agendamento de consulta, vacina e exame, feito com PHP,  MariaDB e XAMPP.

## Estrutura

```
sus/
├── index.php        página com o formulário de agendamento
├── cadastro.php     recebe o formulário e grava no banco
├── conexao.php      conexão com o banco sus_db
├── banco/
│   └── sus_db.sql   script que cria o banco e as tabelas
├── css/
│   └── style.css
└── images/
```

## Como rodar

1. Instale o XAMPP e ligue o **Apache** e o **MySQL**.
2. Copie a pasta `sus` para `C:\xampp\htdocs\`.
3. Abra o MySQL Workbench, conecte em `localhost` (usuário `root`, sem senha) e execute o arquivo `banco/sus_db.sql` **uma vez só**.
4. Acesse `http://localhost/sus/index.php`.

## Banco de dados

Banco `sus_db`, com 3 tabelas: `paciente`, `unidade` e `agendamento`.

---
Site de exemplo, não oficial. Os dados e as unidades são fictícios.
