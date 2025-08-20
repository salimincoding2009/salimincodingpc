show databases;
create database signdb;
use signdb;
create table signtbl (sno int (2) auto_increment not null,fname varchar (40),email varchar (30),password varchar (20),primary key(sno));
describe signtbl;
select * from signtbl; 
