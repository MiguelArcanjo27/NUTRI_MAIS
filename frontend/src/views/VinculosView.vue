<template>
  <div class="auth-wrapper">
  <div class="container">
    <button type="button" class="btn-voltar" @click="voltar">← Voltar</button>
    <h1>{{ titulo }}</h1>
    <p class="subtitle">{{ subtitulo }}</p>

    <div v-if="mensagem" class="alert" :class="{ 'alert-erro': erro }">{{ mensagem }}</div>
    <p v-if="carregando" class="sub">Carregando...</p>

    <!-- CLIENTE: escolhe com quem se vincular -->
    <div v-else-if="papel === 'cliente'" class="list-card">
      <p v-if="profissionais.length === 0" class="sub">Nenhum profissional aprovado disponível ainda.</p>

      <div v-for="p in profissionais" :key="p.id" class="vinculo-item">
        <div class="vinculo-info">
          <strong>{{ p.nome }}</strong>
          <span class="sub">
            {{ p.especialidade }}<template v-if="p.registro_profissional"> · {{ p.registro_profissional }}</template>
          </span>
        </div>
        <button v-if="p.vinculado" type="button" class="btn-desvincular" @click="desvincular(p)">Desvincular</button>
        <button v-else type="button" class="btn-vincular" @click="vincular(p)">Vincular</button>
      </div>
    </div>

    <!-- PROFISSIONAL: vê seus clientes -->
    <div v-else-if="papel === 'profissional'" class="list-card">
      <p v-if="clientes.length === 0" class="sub">Nenhum cliente vinculado a você ainda.</p>

      <div v-for="c in clientes" :key="c.id" class="vinculo-item">
        <div class="vinculo-info">
          <strong>{{ c.nome }}</strong>
          <span class="sub">{{ c.email }} · desde {{ formatarData(c.criado_em) }}</span>
        </div>
      </div>
    </div>

    <!-- ADMIN: visão geral -->
    <div v-else-if="papel === 'admin'" class="list-card">
      <p v-if="vinculos.length === 0" class="sub">Nenhum vínculo criado ainda.</p>

      <div v-for="v in vinculos" :key="v.id" class="vinculo-item">
        <div class="vinculo-info">
          <strong>{{ v.cliente }} → {{ v.profissional }}</strong>
          <span class="sub">{{ v.especialidade }} · {{ formatarData(v.criado_em) }}</span>
        </div>
      </div>
    </div>
  </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'


const BASE_URL = 'http://localhost:8000/api'

async function chamar(caminho, opcoes = {}) {
  const resposta = await fetch(`${BASE_URL}${caminho}`, {
    credentials: 'include',
    headers: { 'Content-Type': 'application/json' },
    ...opcoes,
  })
  const dados = await resposta.json()
  if (!resposta.ok) throw new Error(dados.erro || 'Erro na requisição')
  return dados
}

const papel = ref('')
const profissionais = ref([])
const clientes = ref([])
const vinculos = ref([])
const carregando = ref(true)
const mensagem = ref('')
const erro = ref(false)

const titulo = computed(() => ({
  cliente: 'Meus profissionais',
  profissional: 'Meus clientes',
  admin: 'Vínculos',
}[papel.value] || 'Vínculos'))

const subtitulo = computed(() => ({
  cliente: 'Escolha com quais profissionais você quer acompanhar sua evolução',
  profissional: 'Clientes que escolheram você como profissional',
  admin: 'Todos os vínculos entre clientes e profissionais',
}[papel.value] || ''))

const formatarData = (d) => (d ? d.slice(0, 10).split('-').reverse().join('/') : '')

const router = useRouter()

function voltar() {
  if (window.history.length > 1) router.back()
  else router.push('/profissionais')
}

function avisar(texto, ehErro = false) {
  mensagem.value = texto
  erro.value = ehErro
}

async function carregar() {
  try {
    const dados = await chamar('/vinculos/index.php')
    papel.value = dados.papel
    profissionais.value = dados.profissionais || []
    clientes.value = dados.clientes || []
    vinculos.value = dados.vinculos || []
  } catch (e) {
    avisar(e.message, true)
  } finally {
    carregando.value = false
  }
}

async function vincular(p) {
  try {
    await chamar('/vinculos/index.php', { method: 'POST', body: JSON.stringify({ profissional_id: p.id }) })
    avisar(`Você agora está vinculado a ${p.nome}.`)
    await carregar()
  } catch (e) {
    avisar(e.message, true)
  }
}

async function desvincular(p) {
  if (!confirm(`Desvincular de ${p.nome}?`)) return

  try {
    await chamar(`/vinculos/index.php?profissional_id=${p.id}`, { method: 'DELETE' })
    avisar(`Vínculo com ${p.nome} removido.`)
    await carregar()
  } catch (e) {
    avisar(e.message, true)
  }
}

onMounted(carregar)
</script>

<style scoped>
.sub { font-size: 12px; color: var(--text-muted, #9a9a9a); }

.vinculo-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 14px 0;
  border-bottom: 1px solid var(--border, #26301f);
}
.vinculo-item:last-child { border-bottom: none; }
.vinculo-info { display: flex; flex-direction: column; gap: 2px; }

.btn-vincular,
.btn-desvincular {
  border-radius: 8px;
  padding: 8px 16px;
  font-size: 13px;
  font-weight: 700;
  cursor: pointer;
  flex-shrink: 0;
}
.btn-vincular {
  background: var(--green, #7ED957);
  color: #06120a;
  border: none;
}
.btn-vincular:hover { filter: brightness(0.9); }
.btn-desvincular {
  background: transparent;
  color: #ff8080;
  border: 1px solid #d95757;
}
.btn-desvincular:hover { background: #d95757; color: #fff; }

.auth-wrapper {
  --green: #80e052;
  --green-light: #a0f078;
  --green-dark: #183d27;
  --text: #f4f8f3;
  --muted: #a4b7a8;

  position: relative;
  isolation: isolate;
  min-height: 100vh;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  box-sizing: border-box;
  padding: 48px;
  background:
    radial-gradient(ellipse at 76% 8%, #315c32 0%, transparent 34%),
    radial-gradient(ellipse at 13% 82%, #123b25 0%, transparent 36%),
    linear-gradient(125deg, #06150d 0%, #0b2013 50%, #07130c 100%);
  color: var(--text);
  font-family: Inter, system-ui, -apple-system, sans-serif;
}

.btn-voltar {
  margin-bottom: 16px;
  padding: 8px 14px;
  background: transparent;
  color: var(--text-muted, #9a9a9a);
  border: 1px solid var(--border, #26301f);
  border-radius: 8px;
  font-size: 14px;
  cursor: pointer;
}
.btn-voltar:hover { color: var(--green, #7ED957); border-color: var(--green, #7ED957); }
</style>
