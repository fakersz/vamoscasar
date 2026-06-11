CREATE TABLE IF NOT EXISTS usuarios_admin (
    id BIGSERIAL PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP WITHOUT TIME ZONE NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS configuracoes (
    id BIGSERIAL PRIMARY KEY,
    nome_projeto VARCHAR(120) NOT NULL,
    nome_casal VARCHAR(160) NOT NULL,
    frase_principal VARCHAR(255) NOT NULL,
    texto_historia TEXT NOT NULL,
    data_casamento DATE,
    meta_total NUMERIC(12,2) NOT NULL DEFAULT 30000.00 CHECK (meta_total > 0),
    chave_pix VARCHAR(255) NOT NULL,
    whatsapp VARCHAR(60),
    atualizado_em TIMESTAMP WITHOUT TIME ZONE NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS contribuicoes (
    id BIGSERIAL PRIMARY KEY,
    nome_convidado VARCHAR(120) NOT NULL,
    valor NUMERIC(12,2) NOT NULL CHECK (valor > 0),
    mensagem TEXT,
    status VARCHAR(20) NOT NULL DEFAULT 'pendente' CHECK (status IN ('pendente', 'aprovado', 'recusado')),
    criado_em TIMESTAMP WITHOUT TIME ZONE NOT NULL DEFAULT NOW(),
    atualizado_em TIMESTAMP WITHOUT TIME ZONE NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_contribuicoes_status ON contribuicoes(status);
CREATE INDEX IF NOT EXISTS idx_contribuicoes_criado_em ON contribuicoes(criado_em DESC);

INSERT INTO configuracoes (
    id,
    nome_projeto,
    nome_casal,
    frase_principal,
    texto_historia,
    data_casamento,
    meta_total,
    chave_pix,
    whatsapp
) VALUES (
    1,
    'Vamos Casar!',
    'Joao Silva & Maria Oliveira',
    'Nosso maior presente é construir o futuro juntos.',
    'Decidimos fazer uma celebração simples, com casamento no civil e um almoço em família. Em vez de presentes tradicionais, criamos essa caixinha para quem quiser nos ajudar a realizar nosso sonho de construir uma nova vida juntos.',
    NULL,
    30000.00,
    'pix@exemplo.com',
    '(11) 99999-9999'
) ON CONFLICT (id) DO NOTHING;

SELECT setval(pg_get_serial_sequence('configuracoes', 'id'), (SELECT MAX(id) FROM configuracoes));
