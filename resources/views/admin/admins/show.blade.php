@extends('layouts.admin')

@section('title', 'Detail Admin - SIAKAD SMA OYA')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.admins.index') }}" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-white">Detail Admin</h1>
                <p class="text-gray-300">Informasi lengkap administrator</p>
            </div>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('admin.admins.edit', $admin) }}" class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg transition-colors">
                <i class="fas fa-edit mr-2"></i>
                Edit
            </a>
            @if($admin->id !== auth()->id