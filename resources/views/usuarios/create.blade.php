@extends('layout')

@section('title', 'Cadastrar Usuário - CRUD Laravel')

@section('content')
@php
    if (!isset($errors) || !$errors instanceof \Illuminate\Support\ViewErrorBag) {
        $errors = session('errors', new \Illuminate\Support\ViewErrorBag);
        if (!$errors instanceof \Illuminate\Support\ViewErrorBag) {
            $errors = new \Illuminate\Support\ViewErrorBag;
        }
    }
@endphp
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="bi bi-person-plus-fill me-2"></i>
                    Cadastrar Novo Usuário
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('usuarios.store') }}" method="POST" novalidate>
                    @csrf

                    <!-- Nome -->
                    <div class="mb-3">
                        <label for="nome" class="form-label">
                            Nome Completo <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('nome') is-invalid @enderror" 
                               id="nome" 
                               name="nome" 
                               value="{{ old('nome') }}"
                               placeholder="Digite o nome completo"
                               required
                               autofocus>
                        @error('nome')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               placeholder="exemplo@email.com"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i>
                            O email deve ser único no sistema
                        </div>
                    </div>

                    <!-- Telefone -->
                    <div class="mb-3">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="text" 
                               class="form-control @error('telefone') is-invalid @enderror" 
                               id="telefone" 
                               name="telefone" 
                               value="{{ old('telefone') }}"
                               placeholder="(00) 00000-0000"
                               maxlength="20">
                                @error('telefone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i>
                            O telefone é opcional
                        </div>
                    </div>

                    <!-- Data de Nascimento -->
                    <div class="mb-3">
                        <label for="data_nascimento" class="form-label">Data de Nascimento</label>
                        <input type="date" 
                               class="form-control @error('data_nascimento') is-invalid @enderror" 
                               id="data_nascimento" 
                               name="data_nascimento" 
                               value="{{ old('data_nascimento') }}"
                               max="{{ date('Y-m-d') }}">
                        @error('data_nascimento')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <label for="status" class="form-label">
                            Status <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" 
                                name="status" 
                                required>
                            <option value="">Selecione o status...</option>
                            <option value="ativo" {{ old('status') == 'ativo' ? 'selected' : '' }}>
                                Ativo
                            </option>
                            <option value="inativo" {{ old('status') == 'inativo' ? 'selected' : '' }}>
                                Inativo
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>

                    <!-- Botões -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save me-1"></i>
                            Cadastrar Usuário
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Card com informações -->
        <div class="card mt-3 border-info">
            <div class="card-body">
                <h6 class="card-title">
                    <i class="bi bi-info-circle text-info me-1"></i>
                    Informações
                </h6>
                <ul class="mb-0 small">
                    <li>Campos marcados com <span class="text-danger">*</span> são obrigatórios</li>
                    <li>O email deve ser único e válido</li>
                    <li>O telefone será formatado automaticamente</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Máscara para telefone
    document.getElementById('telefone').addEventListener('input', function (e) {
        let value = e.target.value.replace(/\D/g, '');
        
        if (value.length <= 11) {
            if (value.length <= 10) {
                // Formato: (00) 0000-0000
                value = value.replace(/^(\d{2})(\d)/g, '($1) $2');
                value = value.replace(/(\d)(\d{4})$/, '$1-$2');
            } else {
                // Formato: (00) 00000-0000
                value = value.replace(/^(\d{2})(\d)/g, '($1) $2');
                value = value.replace(/(\d)(\d{4})$/, '$1-$2');
            }
        }
        
        e.target.value = value;
    });
</script>
@endpush
