<template>
  <NavBar />
  <div class="container">
    <h1>Pesquisar</h1>
    <p class="subtitle">Encontre profissionais e funções do Nutri+</p>

    <div class="campo-busca">
      <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 21l-4.3-4.3M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16z" />
      </svg>
      <input
        v-model="q"
        type="search"
        placeholder="Buscar profissional ou função..."
        aria-label="Buscar"
        autofocus
      />
    </div>

    <div class="chips">
      <button
        v-for="e in especialidades"
        :key="e.valor"
        type="button"
        class="chip"
        :class="{ ativo: especialidade === e.valor }"
        @click="especialidade = e.valor"
      >{{ e.rotulo }}</button>
    </div>

    <div v-if="mensagem" class="alert" :class="{ 'alert-erro': erro }">{{ mensagem }}</div>

    <!-- Profissionais (principal) -->
    <section class="bloco">
      <h3>Profissionais</h3>
      <p v-if="carregando" class="sub">Buscando...</p>
      <p v-else-if="profissionais.length === 0" class="sub">Nenhum profissional encontrado.</p>

      <div v-for="p in profissionais" :key="p.id" class="resultado">
        <div class="resultado-info">
          <strong>{{ p.nome }}</strong>
          <span class="sub">
            {{ p.especialidade }}<template v-if="p.registro_profissional"> · {{ p.registro_profissional }}</template>
          </span>
        </div>

        <template v-if="papel === 'cliente'">
          <button v-if="p.vinculado" type="button" class="btn-desvincular" @click="alternar(p)">Desvincular</button>
          <button v-else type="button" class="btn-vincular" @click="alternar(p)">Vincular</button>
        </template>
      </div>
    </section>

    <!-- Funções do sistema: aparecem quando o texto combina -->
    <section v-if="atalhos.length" class="bloco">
      <h3>Funções do sistema</h3>
      <router-link v-for="a in atalhos" :key="a.to" :to="a.to" class="atalho">
        <strong>{{ a.rotulo }}</strong>
        <span class="sub">{{ a.desc }}</span>
      </router-link>
    </section>
  </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import NavBar from './NavBar.vue'

// Mesma URL base do services/api.js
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

const q = ref('')
const especialidade = ref('')
const profissionais = ref([])
const papel = ref('cliente')
const carregando = ref(true)
const mensagem = ref('')
const erro = ref(false)

const especialidades = [
  { valor: '', rotulo: 'Todos' },
  { valor: 'Nutricionista', rotulo: 'Nutricionistas' },
  { valor: 'Personal Trainer', rotulo: 'Personal trainers' },
]

// Para adicionar uma função nova à busca, é só incluir uma linha aqui.
// "palavras" são sinônimos que também fazem a função aparecer.
const funcoes = [
  { to: '/dashboard', rotulo: 'Dashboard', desc: 'Resumo do seu dia', palavras: 'inicio home resumo painel calorias passos' },
  { to: '/dieta', rotulo: 'Dieta', desc: 'Registrar e ver suas refeições', palavras: 'refeicao alimento comida cardapio caloria horario' },
  { to: '/treino', rotulo: 'Treinos', desc: 'Registrar e ver seus treinos', palavras: 'exercicio academia musculacao cardio' },
  { to: '/evolucao', rotulo: 'Evolução', desc: 'Peso e percentual de gordura', palavras: 'peso gordura progresso grafico medidas' },
  { to: '/vinculos', rotulo: 'Meus vínculos', desc: 'Profissionais que acompanham você', palavras: 'vincular profissional cliente nutricionista personal' },
  { to: '/loja', rotulo: 'Loja', desc: 'Marketplace do Nutri+', palavras: 'comprar cupom cashback marketplace produtos' },
  { to: '/profissionais', rotulo: 'Cadastro de profissionais', desc: 'Cadastrar nutricionistas e personal trainers', palavras: 'cadastrar registro crn cref' },
]

const normalizar = (texto) => texto.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase()

const atalhos = computed(() => {
  const termo = normalizar(q.value.trim())
  if (!termo) return []
  return funcoes.filter((f) => normalizar(`${f.rotulo} ${f.desc} ${f.palavras}`).includes(termo))
})

function avisar(texto, ehErro = false) {
  mensagem.value = texto
  erro.value = ehErro
}

// Evita que uma resposta antiga sobrescreva uma busca mais nova
let contador = 0

async function buscar() {
  const minha = ++contador
  carregando.value = true

  try {
    const params = new URLSearchParams({ q: q.value.trim(), especialidade: especialidade.value })
    const dados = await chamar(`/profissionais/buscar.php?${params}`)
    if (minha !== contador) return
    papel.value = dados.papel
    profissionais.value = dados.profissionais
  } catch (e) {
    if (minha === contador) avisar(e.message, true)
  } finally {
    if (minha === contador) carregando.value = false
  }
}

let timer
watch([q, especialidade], () => {
  clearTimeout(timer)
  timer = setTimeout(buscar, 300)
})

async function alternar(p) {
  try {
    if (p.vinculado) {
      if (!confirm(`Desvincular de ${p.nome}?`)) return
      await chamar(`/vinculos/index.php?profissional_id=${p.id}`, { method: 'DELETE' })
      avisar(`Vínculo com ${p.nome} removido.`)
    } else {
      await chamar('/vinculos/index.php', { method: 'POST', body: JSON.stringify({ profissional_id: p.id }) })
      avisar(`Você agora está vinculado a ${p.nome}.`)
    }
    await buscar()
  } catch (e) {
    avisar(e.message, true)
  }
}

onMounted(buscar)
</script>

<style scoped>
.sub { font-size: 12px; color: var(--text-muted, #9a9a9a); }

.campo-busca { position: relative; margin-bottom: 14px; }
.campo-busca svg {
  position: absolute;
  left: 14px;
  top: 50%;
  transform: translateY(-50%);
  color: var(--text-muted, #9a9a9a);
  pointer-events: none;
}
.campo-busca input {
  width: 100%;
  padding: 14px 16px 14px 44px;
  font-size: 15px;
  background: #0f130d;
  color: var(--text, #e9e9e9);
  border: 1px solid var(--border, #26301f);
  border-radius: 14px;
}
.campo-busca input:focus { outline: none; border-color: #ffb347; }

.chips { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; }
.chip {
  padding: 7px 14px;
  font-size: 13px;
  font-weight: 600;
  color: var(--text-muted, #9a9a9a);
  background: transparent;
  border: 1px solid var(--border, #26301f);
  border-radius: 999px;
  cursor: pointer;
}
.chip.ativo { color: #ffb347; border-color: #ffb347; background: rgba(255, 179, 71, 0.12); }

.bloco {
  background: var(--bg-card, #12160f);
  border: 1px solid var(--border, #26301f);
  border-radius: 14px;
  padding: 18px 20px;
  margin-bottom: 16px;
}
.bloco h3 { margin: 0 0 10px; font-size: 16px; }

.resultado {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 12px 0;
  border-bottom: 1px solid var(--border, #26301f);
}
.resultado:last-child { border-bottom: none; }
.resultado-info { display: flex; flex-direction: column; gap: 2px; }

.btn-vincular,
.btn-desvincular {
  flex-shrink: 0;
  border-radius: 8px;
  padding: 8px 16px;
  font-size: 13px;
  font-weight: 700;
  cursor: pointer;
}
.btn-vincular { background: var(--green, #7ED957); color: #06120a; border: none; }
.btn-vincular:hover { filter: brightness(0.9); }
.btn-desvincular { background: transparent; color: #ff8080; border: 1px solid #d95757; }
.btn-desvincular:hover { background: #d95757; color: #fff; }

.atalho {
  display: flex;
  flex-direction: column;
  gap: 2px;
  padding: 12px 0;
  border-bottom: 1px solid var(--border, #26301f);
  color: inherit;
  text-decoration: none;
}
.atalho:last-child { border-bottom: none; }
.atalho:hover strong { color: #ffb347; }
</style>
