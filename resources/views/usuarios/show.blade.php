@extends('layout')

@section('title', 'Detalhes do Usuário - CRUD Laravel')

@section('content')
@php
    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag;
@endphp
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="bi bi-person-circle me-2"></i>
                    Detalhes do Usuário
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th width="35%" class="bg-light">
                                <i class="bi bi-hash me-1"></i> ID
                            </th>
                            <td>{{ $usuario->id }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">
                                <i class="bi bi-person me-1"></i> Nome Completo
                            </th>
                            <td><strong>{{ $usuario->nome }}</strong></td>
                        </tr>
                        <tr>
                            <th class="bg-light">
                                <i class="bi bi-envelope me-1"></i> Email
                            </th>
                            <td>
                                <a href="mailto:{{ $usuario->email }}" class="text-decoration-none">
                                    {{ $usuario->email }}
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">
                                <i class="bi bi-telephone me-1"></i> Telefone
                            </th>
                            <td>
                                @if($usuario->telefone)
                                    <a href="tel:{{ preg_replace('/\D/', '', $usuario->telefone) }}" 
                                       class="text-decoration-none">
                                        {{ $usuario->telefone }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">
                                <i class="bi bi-calendar me-1"></i> Data de Nascimento
                            </th>
                            <td>
                                @if($usuario->data_nascimento)
                                    {{ $usuario->data_nascimento->format('d/m/Y') }}
                                    <span class="text-muted">
                                        ({{ $usuario->data_nascimento->age }} anos)
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">
                                <i class="bi bi-toggle-on me-1"></i> Status
                            </th>
                            <td>
                                @if($usuario->status == 'ativo')
                                    <span class="badge bg-success badge-status">
                                        <i class="bi bi-check-circle me-1"></i>Ativo
                                    </span>
                                @else
                                    <span class="badge bg-danger badge-status">
                                        <i class="bi bi-x-circle me-1"></i>Inativo
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">
                                <i class="bi bi-clock me-1"></i> Cadastrado em
                            </th>
                            <td>{{ $usuario->created_at->format('d/m/Y \à\s H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">
                                <i class="bi bi-clock-history me-1"></i> Última Atualização
                            </th>
                            <td>
                                {{ $usuario->updated_at->format('d/m/Y \à\s H:i:s') }}
                                @if($usuario->created_at != $usuario->updated_at)
                                    <span class="text-muted">
                                        ({{ $usuario->updated_at->diffForHumans() }})
                                    </span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>

                <hr>

                <!-- Botões de Ação -->
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Voltar para Lista
                    </a>
                    <div class="d-flex gap-2">
                        <a href="{{ route('usuarios.edit', $usuario->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil-square me-1"></i>
                            Editar
                        </a>
                        <button type="button" 
                                class="btn btn-danger" 
                                onclick="confirmarExclusao()">
                            <i class="bi bi-trash me-1"></i>
                            Excluir
                        </button>
                    </div>
                </div>

                <!-- Form de exclusão (oculto) -->
                <form id="delete-form" 
                      action="{{ route('usuarios.destroy', $usuario->id) }}" 
                      method="POST" 
                      class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>

        <!-- Card com Timeline -->
        <div class="card mt-3 border-secondary">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="bi bi-clock-history me-1"></i>
                    Linha do Tempo
                </h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="bi bi-circle-fill text-success me-2" style="font-size: 0.5rem;"></i>
                        <strong>Criado:</strong> {{ $usuario->created_at->format('d/m/Y H:i:s') }}
                        <span class="text-muted">({{ $usuario->created_at->diffForHumans() }})</span>
                    </li>
                    @if($usuario->created_at != $usuario->updated_at)
                    <li>
                        <i class="bi bi-circle-fill text-warning me-2" style="font-size: 0.5rem;"></i>
                        <strong>Atualizado:</strong> {{ $usuario->updated_at->format('d/m/Y H:i:s') }}
                        <span class="text-muted">({{ $usuario->updated_at->diffForHumans() }})</span>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function confirmarExclusao() {
        if (confirm('Tem certeza que deseja excluir o usuário "{{ $usuario->nome }}"?\n\nEsta ação não pode ser desfeita.')) {
            document.getElementById('delete-form').submit();
        }
    }
</script>
@endpush
