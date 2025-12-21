<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterPacienteRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    /**
     * Registrar novo usuário
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'O campo nome é obrigatório.',
            'email.required' => 'O campo email é obrigatório.',
            'email.email' => 'O campo email deve ser um email válido.',
            'email.unique' => 'Este email já está registrado.',
            'password.required' => 'O campo senha é obrigatório.',
            'password.min' => 'A senha deve ter no mínimo 8 caracteres.',
            'password.confirmed' => 'As senhas não correspondem.',
        ]);

        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            // Atribuir role padrão (usuário comum)
            $user->assignRole('user');

            $token = $user->createToken('auth_token')->plainTextToken;

            Log::info('Novo usuário registrado', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => request()->ip(),
            ]);

            return response()->json([
                'message' => 'Usuário registrado com sucesso',
                'user' => $user,
                'token' => $token,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Erro ao registrar usuário', [
                'email' => $validated['email'],
                'error' => $e->getMessage(),
                'ip' => request()->ip(),
            ]);
            return response()->json([
                'message' => 'Erro ao registrar usuário',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Login - Gerar token Sanctum
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'O campo email é obrigatório.',
            'email.email' => 'O campo email deve ser um email válido.',
            'password.required' => 'O campo senha é obrigatório.',
        ]);

        try {
            $user = User::where('email', $credentials['email'])->first();

            if (!$user || !Hash::check($credentials['password'], $user->password)) {
                Log::warning('Tentativa de login com credenciais inválidas', [
                    'email' => $credentials['email'],
                    'ip' => request()->ip(),
                ]);
                return response()->json([
                    'message' => 'Email ou senha inválidos',
                ], 401);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            Log::info('Login realizado com sucesso', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => request()->ip(),
            ]);

            return response()->json([
                'message' => 'Login realizado com sucesso',
                'user' => $user,
                'token' => $token,
                'roles' => $user->getRoleNames(),
                'permissions' => $user->getPermissionNames(),
            ], 200);
        } catch (\Exception $e) {
            Log::error('Erro ao fazer login', [
                'email' => $credentials['email'],
                'error' => $e->getMessage(),
                'ip' => request()->ip(),
            ]);
            return response()->json([
                'message' => 'Erro ao fazer login',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obter usuário autenticado
     */
    public function me(): JsonResponse
    {
        try {
            $user = auth()->user();

            if (!$user) {
                return response()->json([
                    'message' => 'Não autenticado',
                ], 401);
            }

            return response()->json([
                'user' => $user,
                'roles' => $user->getRoleNames(),
                'permissions' => $user->getPermissionNames(),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao obter usuário',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Logout - Revogar token Sanctum
     */
    public function logout(): JsonResponse
    {
        try {
            $user = auth()->user();
            auth()->user()->tokens()->delete();

            Log::info('Logout realizado com sucesso', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => request()->ip(),
            ]);

            return response()->json([
                'message' => 'Logout realizado com sucesso',
            ], 200);
        } catch (\Exception $e) {
            Log::error('Erro ao fazer logout', [
                'error' => $e->getMessage(),
                'ip' => request()->ip(),
            ]);
            return response()->json([
                'message' => 'Erro ao fazer logout',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Registrar novo paciente (auto-cadastro público)
     */
    public function registerPaciente(RegisterPacienteRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            // Criar usuário
            $user = User::create([
                'name' => $validated['nome'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            // Criar paciente
            $paciente = $user->paciente()->create([
                'nome' => $validated['nome'],
                'email' => $validated['email'],
                'cpf' => $validated['cpf'],
                'telefone' => $validated['telefone'],
                'data_nascimento' => $validated['data_nascimento'],
                'genero' => $validated['genero'],
            ]);

            // Atribuir role paciente
            $user->assignRole('paciente');

            $token = $user->createToken('auth_token')->plainTextToken;

            Log::info('Novo paciente registrado', [
                'user_id' => $user->id,
                'paciente_id' => $paciente->id,
                'email' => $user->email,
                'cpf' => $validated['cpf'],
                'ip' => request()->ip(),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Paciente registrado com sucesso',
                'data' => [
                    'user' => $user,
                    'paciente' => $paciente,
                    'token' => $token,
                    'roles' => $user->getRoleNames(),
                ]
            ], 201);
        } catch (\Exception $e) {
            Log::error('Erro ao registrar paciente', [
                'email' => $validated['email'],
                'cpf' => $validated['cpf'],
                'error' => $e->getMessage(),
                'ip' => request()->ip(),
            ]);
            return response()->json([
                'status' => 'error',
                'message' => 'Erro ao registrar paciente',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
