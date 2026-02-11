@extends('layout')

@section('title', 'Lista de Usuários - CRUD Laravel')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-list-ul me-2"></i>
                    Lista de Usuários
                </h5>
                <a href="{{ route('usuarios.create') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>
                    Novo Usuário
                </a>
            </div>
            <div class="card-body">
                @if($usuarios->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">ID</th>
                                    <th width="25%">Nome</th>
                                    <th width="20%">Email</th>
                                    <th width="15%">Telefone</th>
                                    <th width="12%">Data Nasc.</th>
                                    <th width="10%" class="text-center">Status</th>
                                    <th width="13%" class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($usuarios as $usuario)
                                <tr>
                                    <td><strong>{{ $usuario->id }}</strong></td>
                                    <td>{{ $usuario->nome }}</td>
                                    <td>
                                        <a href="mailto:{{ $usuario->email }}" class="text-decoration-none">
                                            {{ $usuario->email }}
                                        </a>
                                    </td>
                                    <td>{{ $usuario->telefone ?? '-' }}</td>
                                    <td>
                                        @if($usuario->data_nascimento)
                                            {{ \Carbon\Carbon::parse($usuario->data_nascimento)->format('d/m/Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-center">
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
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('usuarios.show', $usuario->id) }}" 
                                               class="btn btn-info btn-sm" 
                                               title="Visualizar"
                                               data-bs-toggle="tooltip">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('usuarios.edit', $usuario->id) }}" 
                                               class="btn btn-warning btn-sm" 
                                               title="Editar"
                                               data-bs-toggle="tooltip">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-danger btn-sm" 
                                                    title="Excluir"
                                                    data-bs-toggle="tooltip"
                                                    onclick="confirmarExclusao({{ $usuario->id }}, '{{ $usuario->nome }}')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                        
                                        <!-- Form de exclusão (oculto) -->
                                        <form id="delete-form-{{ $usuario->id }}" 
                                              action="{{ route('usuarios.destroy', $usuario->id) }}" 
                                              method="POST" 
                                              class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginação -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $usuarios->firstItem() }} a {{ $usuarios->lastItem() }} 
                            de {{ $usuarios->total() }} registros
                        </div>
                        <div>
                            {{ $usuarios->links() }}
                        </div>
                    </div>
                @else
                    <div class="alert alert-info text-center mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Nenhum usuário cadastrado ainda.
                        <a href="{{ route('usuarios.create') }}" class="alert-link">Clique aqui para cadastrar o primeiro usuário</a>.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Função para confirmar exclusão
    function confirmarExclusao(id, nome) {
        if (confirm('Tem certeza que deseja excluir o usuário "' + nome + '"?\n\nEsta ação não pode ser desfeita.')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
    
    // Ativar tooltips do Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
</script>
@endpush
