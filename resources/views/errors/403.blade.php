@extends('errors.layout')

@section('code', '403')
@section('heading', 'Akses Tidak Diizinkan')
@section('message', $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman atau melakukan tindakan ini.')
