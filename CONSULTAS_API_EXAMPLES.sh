#!/bin/bash

# API DE CONSULTAS - EXEMPLOS DE USO

# Variáveis
BASE_URL="http://localhost:8000/v1"
TOKEN="seu_token_aqui"

echo "========================================="
echo "1. FAZER LOGIN"
echo "========================================="
curl -X POST "$BASE_URL/auth/login" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "admin123456"
  }'

echo -e "\n\n========================================="
echo "2. LISTAR TODAS AS CONSULTAS"
echo "========================================="
curl -X GET "$BASE_URL/consultas" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"

echo -e "\n\n========================================="
echo "3. CRIAR NOVA CONSULTA"
echo "========================================="
curl -X POST "$BASE_URL/consultas" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "paciente_id": 1,
    "profissional_id": 1,
    "empresa_id": 1,
    "data_hora": "2025-12-10 14:30:00",
    "valor": 150.00
  }'

echo -e "\n\n========================================="
echo "4. OBTER CONSULTA ESPECÍFICA"
echo "========================================="
curl -X GET "$BASE_URL/consultas/1" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"

echo -e "\n\n========================================="
echo "5. ATUALIZAR CONSULTA"
echo "========================================="
curl -X PUT "$BASE_URL/consultas/1" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "valor": 200.00
  }'

echo -e "\n\n========================================="
echo "6. LISTAR CONSULTAS POR PACIENTE"
echo "========================================="
curl -X GET "$BASE_URL/consultas/paciente/1" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"

echo -e "\n\n========================================="
echo "7. LISTAR CONSULTAS POR PROFISSIONAL"
echo "========================================="
curl -X GET "$BASE_URL/consultas/profissional/1" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"

echo -e "\n\n========================================="
echo "8. LISTAR CONSULTAS POR EMPRESA"
echo "========================================="
curl -X GET "$BASE_URL/consultas/empresa/1" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"

echo -e "\n\n========================================="
echo "9. DELETAR CONSULTA"
echo "========================================="
curl -X DELETE "$BASE_URL/consultas/1" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json"
