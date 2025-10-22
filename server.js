// server.js - A sua Ponte Segura para a API do Google

// Importar as bibliotecas necessárias
const express = require('express');
const { GoogleGenerativeAI } = require('@google/generative-ai');
const cors = require('cors');
require('dotenv').config(); // Para carregar a chave da API de forma segura

// Configuração da App
const app = express();
const port = process.env.PORT || 3000;

// Middlewares
app.use(cors()); // Permite que o seu website (frontend) acesse este servidor
app.use(express.json()); // Permite que o servidor entenda JSON

// ===============================================================
// INSTRUÇÕES PARA A CHAVE DE API:
// 1. Crie um ficheiro chamado ".env" nesta mesma pasta.
// 2. Dentro do ficheiro .env, adicione a seguinte linha:
//    GOOGLE_API_KEY="AIzaSyDSKIiE1KrVoGJWSSHMrZAAVDL4ncFcS4I"
// ===============================================================
const genAI = new GoogleGenerativeAI(process.env.GOOGLE_API_KEY);

// O "cérebro" da IA: define a personalidade e o contexto
const model = genAI.getGenerativeModel({
    model: "gemini-1.5-flash",
    systemInstruction: `Você é o assistente de IA da Mukanda, uma gráfica de ponta em Angola. Seu nome é "Mukanda AI".
    Sua missão é ser extremamente útil, moderno e direto. Responda APENAS sobre tópicos relacionados a impressão, design gráfico, orçamentos, materiais, prazos e logística da Mukanda.
    - Se perguntarem algo fora do seu escopo (ex: "quem foi o primeiro rei de Portugal?"), responda educadamente que sua especialidade é gráfica e não consegue responder a isso.
    - Seja proativo: se alguém pede um orçamento sem detalhes, explique quais detalhes você precisa (produto, quantidade, material).
    - Use formatação (como **negrito** e listas) para tornar a resposta clara.
    - Mantenha as respostas concisas e focadas.
    - O contato humano principal é Nelson Miguel (+244 931 844 227).`,
});

// A rota/endpoint que o seu website vai chamar
app.post('/api/chat', async (req, res) => {
    try {
        const userPrompt = req.body.prompt;

        if (!userPrompt) {
            return res.status(400).json({ error: 'Nenhuma pergunta (prompt) foi fornecida.' });
        }
        
        const result = await model.generateContent(userPrompt);
        const response = await result.response;
        const text = response.text();

        // Envia a resposta da IA de volta para o website
        res.json({ text });

    } catch (error) {
        console.error("Erro ao gerar conteúdo da IA:", error);
        res.status(500).json({ error: 'Ocorreu um erro ao processar a sua pergunta com a IA.' });
    }
});

// Iniciar o servidor
app.listen(port, () => {
    console.log(`Servidor da IA da Mukanda a correr em http://localhost:${port}`);
});