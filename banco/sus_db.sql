-- =====================================================
-- Saúde para todos (SUS) -- banco de dados de agendamento
-- Rodar no MySQL Workbench / phpMyAdmin (XAMPP + MariaDB)
-- =====================================================

create database if not exists sus_db;
use sus_db;

create table paciente(
  id_paciente int auto_increment primary key,
  nome varchar(100),
  cpf varchar(14),
  nascimento date,
  cns varchar(30),
  telefone varchar(20),
  email varchar(100)
);

create table unidade(
  id_unidade int auto_increment primary key,
  nome varchar(100)
);

create table agendamento(
  id_agendamento int auto_increment primary key,
  id_paciente int,
  id_unidade int,
  tipo varchar(20),          -- consulta, vacina ou exame
  data_preferida date,
  turno varchar(10),         -- manha ou tarde
  prioridade boolean,
  observacoes text,
  lgpd boolean,
  foreign key (id_paciente) references paciente(id_paciente),
  foreign key (id_unidade) references unidade(id_unidade)
);

insert into unidade (nome) values
  ('UBS Centro'),
  ('UBS Bairro Norte'),
  ('UBS Bairro Sul'),
  ('Policlínica Municipal');
