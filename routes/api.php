<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\ProfissionalController;
use App\Http\Controllers\EspecializacaoController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\ExameTipoController;
use App\Http\Controllers\ExameController;
use App\Http\Controllers\ProntuarioController;
use App\Http\Controllers\ReceitaController;
use App\Http\Controllers\Auth\AuthController;

// Rotas públicas de autenticação
Route::prefix('v1')->group(function () {
    Route::post('auth/login', [AuthController::class, 'login'])->name('auth.login');
    Route::post('auth/registrar-paciente', [AuthController::class, 'registerPaciente'])->name('auth.register-paciente');
});

// Rotas protegidas pela autenticação
Route::prefix('v1')->middleware('api_auth')->group(function () {
    // Rotas de autenticação
    Route::get('auth/me', [AuthController::class, 'me'])->name('auth.me');
    Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
    
    // Leitura de recursos (públicas para usuários autenticados)
    Route::get('pacientes', [PacienteController::class, 'index'])->name('pacientes.index');
    Route::get('pacientes/{paciente}', [PacienteController::class, 'show'])->name('pacientes.show');
    Route::get('profissionais', [ProfissionalController::class, 'index'])->name('profissionais.index');
    Route::get('profissionais/{profissional}', [ProfissionalController::class, 'show'])->name('profissionais.show');
    Route::get('especializacoes', [EspecializacaoController::class, 'index'])->name('especializacoes.index');
    Route::get('especializacoes/{especializacao}', [EspecializacaoController::class, 'show'])->name('especializacoes.show');
    Route::get('empresas', [EmpresaController::class, 'index'])->name('empresas.index');
    Route::get('empresas/{empresa}', [EmpresaController::class, 'show'])->name('empresas.show');
    Route::get('consultas', [ConsultaController::class, 'index'])->name('consultas.index');
    Route::get('consultas/{consulta}', [ConsultaController::class, 'show'])->name('consultas.show');
    Route::get('exame-tipos', [ExameTipoController::class, 'index'])->name('exame-tipos.index');
    Route::get('exame-tipos/{exameTipo}', [ExameTipoController::class, 'show'])->name('exame-tipos.show');
    Route::get('exames', [ExameController::class, 'index'])->name('exames.index');
    Route::get('exames/{exame}', [ExameController::class, 'show'])->name('exames.show');

    // Prontuários (acesso controlado no service)
    Route::get('prontuarios', [ProntuarioController::class, 'index'])->name('prontuarios.index');
    Route::get('prontuarios/{prontuario}', [ProntuarioController::class, 'show'])->name('prontuarios.show');
    Route::get('pacientes/{paciente}/prontuarios', [ProntuarioController::class, 'porPaciente'])->name('prontuarios.por-paciente');

    // Rotas para pacientes agendarem consultas e exames
    Route::post('consultas', [ConsultaController::class, 'store'])->name('consultas.store');
    Route::post('exames', [ExameController::class, 'store'])->name('exames.store');

    // Rotas para atualizar status (pacientes, profissionais e admin com permissões específicas)
    Route::put('consultas/{consulta}/status', [ConsultaController::class, 'updateStatus'])->name('consultas.updateStatus');
    Route::put('exames/{exame}/status', [ExameController::class, 'updateStatus'])->name('exames.updateStatus');

    // Receitas - leitura por todos (pacientes veem apenas as suas)
    Route::get('receitas', [ReceitaController::class, 'index'])->name('receitas.index');
    Route::get('receitas/{receita}', [ReceitaController::class, 'show'])->name('receitas.show');

    // Prontuários e Receitas - apenas profissionais e admin podem criar
    Route::middleware('role_profissional')->group(function () {
        Route::post('prontuarios', [ProntuarioController::class, 'store'])->name('prontuarios.store');
        Route::put('prontuarios/{prontuario}', [ProntuarioController::class, 'update'])->name('prontuarios.update');
        Route::post('receitas', [ReceitaController::class, 'store'])->name('receitas.store');
    });

    // Operações de escrita - apenas admin
    Route::middleware('role_admin')->group(function () {
        // Autenticação
        Route::post('auth/register', [AuthController::class, 'register'])->name('auth.register');

        // Pacientes
        Route::post('pacientes', [PacienteController::class, 'store'])->name('pacientes.store');
        Route::put('pacientes/{paciente}', [PacienteController::class, 'update'])->name('pacientes.update');
        Route::delete('pacientes/{paciente}', [PacienteController::class, 'destroy'])->name('pacientes.destroy');

        // Profissionais
        Route::post('profissionais', [ProfissionalController::class, 'store'])->name('profissionais.store');
        Route::put('profissionais/{profissional}', [ProfissionalController::class, 'update'])->name('profissionais.update');
        Route::delete('profissionais/{profissional}', [ProfissionalController::class, 'destroy'])->name('profissionais.destroy');

        // Especializações
        Route::post('especializacoes', [EspecializacaoController::class, 'store'])->name('especializacoes.store');
        Route::put('especializacoes/{especializacao}', [EspecializacaoController::class, 'update'])->name('especializacoes.update');
        Route::delete('especializacoes/{especializacao}', [EspecializacaoController::class, 'destroy'])->name('especializacoes.destroy');

        // Empresas
        Route::post('empresas', [EmpresaController::class, 'store'])->name('empresas.store');
        Route::put('empresas/{empresa}', [EmpresaController::class, 'update'])->name('empresas.update');
        Route::delete('empresas/{empresa}', [EmpresaController::class, 'destroy'])->name('empresas.destroy');

        // Consultas (atualização e deleção só admin)
        Route::put('consultas/{consulta}', [ConsultaController::class, 'update'])->name('consultas.update');
        Route::delete('consultas/{consulta}', [ConsultaController::class, 'destroy'])->name('consultas.destroy');

        // Tipos de Exame
        Route::post('exame-tipos', [ExameTipoController::class, 'store'])->name('exame-tipos.store');
        Route::put('exame-tipos/{exameTipo}', [ExameTipoController::class, 'update'])->name('exame-tipos.update');
        Route::delete('exame-tipos/{exameTipo}', [ExameTipoController::class, 'destroy'])->name('exame-tipos.destroy');

        // Exames (atualização e deleção só admin)
        Route::put('exames/{exame}', [ExameController::class, 'update'])->name('exames.update');
        Route::delete('exames/{exame}', [ExameController::class, 'destroy'])->name('exames.destroy');
    });
});
