create database WebInfo;
use WebInfo;

create table students(
id int auto_increment primary key,
name varchar(70),
email varchar(85),
password varchar(40));


create table marks(
id int auto_increment primary key,
student_id int,
subject varchar(40),
marks int);


create table admin(
id int auto_increment primary key,
name varchar(50),
password varchar(30));

insert into admin (name, password)
values ('admin', '1234');

create table profile (
id int auto_increment primary key,
student_id int,
phone varchar(20),
address varchar(100)
);