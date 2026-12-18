<template>
  <NavBar />
  <div class="container perfil">
    <div class="cabecalho">
      <div class="avatar-grande">{{ iniciais }}</div>
      <h1>{{ usuario?.nome || '...' }}</h1>
      <p class="sub">{{ usuario?.email }}</p>
      <span v-if="usuario" class="selo">{{ rotuloPapel }}</span>
    </div>

    <div v-if="erro" class="alert alert-erro">{{ erro }}</div>

    <section class="bloco">
      <h3>Minha conta</h3>
      <dl class="dados">
        <div><dt>Nome</dt><dd>{{ usuario?.nome || '—' }}</dd></div>
        <div><dt>E-mail</dt><dd>{{ usuario?.email || '—' }}</dd></div>
        <div><dt>Tipo de conta</dt><dd>{{ rotuloPapel }}</dd></div>
        <div v-if="desde"><dt>Membro desde</dt><dd>{{ desde }}</dd></div>
      </dl>
    </section>

    <section class="bloco">
      <h3>Atalhos</h3>
      <router-link to="/evolucao" class="atalho">
        <span>Minha evolução</span><span class="seta">›</span>
      </router-link>
      <router-link to="/vinculos" class="atalho">
        <span>{{ rotuloVinculos }}</span><span class="seta">›</span>
      </router-link>
    </section>

    <button type="button" class="btn-sair" @click="sair">Sair da conta</button>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import NavBar from './NavBar.vue'
import { api } from '../services/api'

const router = useRouter()
const usuario = ref(null)
const erro = ref('')

const papeis = { cliente: 'Cliente', profissional: 'Profissional', admin: 'Administrador' }
const papel = computed(() => usuario.value?.role || 'cliente')
const rotuloPapel = computed(() => papeis[papel.value] || 'Cliente')
const rotuloVinculos = computed(() => (
  { profissional: 'Meus clientes', admin: 'Vínculos' }[papel.value] || 'Meus profissionais'
))

const iniciais = computed(() => {
  const partes = (usuario.value?.nome || '').trim().split(/\s+/).filter(Boolean)
  const primeira = partes[0]?.[0] || ''
  const ultima = partes.length > 1 ? partes[partes.length - 1][0] : ''
  return (primeira + ultima).toUpperCase() || '?'
})

// Só aparece se o back-end enviar a data de criação da conta
const desde = computed(() => {
  const data = usuario.value?.criado_em
  return data ? data.slice(0, 10).split('-').reverse().join('/') : ''
})

onMounted(async () => {
  try {
    const { usuario: u } = await api.eu()
    usuario.value = u
  } catch (e) {
    erro.value = e.message
  }
})

async function sair() {
  try {
    await api.logout()
  } finally {
    router.push('/login')
  }
}
</script>

<style scoped>
.perfil { max-width: 560px; }
.sub { font-size: 13px; color: var(--text-muted, #9a9a9a); margin: 0; }

.cabecalho { display: flex; flex-direction: column; align-items: center; text-align: center; margin-bottom: 24px; }
.cabecalho h1 { margin: 12px 0 4px; font-size: 24px; }
.avatar-grande {
  width: 84px;
  height: 84px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 30px;
  font-weight: 800;
  color: #06120a;
  background: var(--green, #7ED957);
  border-radius: 50%;
}
.selo {
  margin-top: 10px;
  padding: 4px 12px;
  font-size: 12px;
  font-weight: 700;
  color: var(--green, #7ED957);
  background: rgba(126, 217, 87, 0.12);
  border-radius: 999px;
}

.bloco {
  background: var(--bg-card, #12160f);
  border: 1px solid var(--border, #26301f);
  border-radius: 14px;
  padding: 18px 20px;
  margin-bottom: 16px;
}
.bloco h3 { margin: 0 0 8px; font-size: 16px; }

.dados { margin: 0; }
.dados > div {
  display: flex;
  justify-content: space-between;
  gap: 16px;
  padding: 10px 0;
  border-bottom: 1px solid var(--border, #26301f);
}
.dados > div:last-child { border-bottom: none; }
.dados dt { color: var(--text-muted, #9a9a9a); font-size: 14px; }
.dados dd { margin: 0; font-size: 14px; font-weight: 600; text-align: right; word-break: break-all; }

.atalho {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 0;
  color: inherit;
  font-size: 14px;
  font-weight: 600;
  text-decoration: none;
  border-bottom: 1px solid var(--border, #26301f);
}
.atalho:last-child { border-bottom: none; }
.atalho:hover { color: var(--green, #7ED957); }
.seta { color: var(--text-muted, #9a9a9a); font-size: 20px; }

.btn-sair {
  width: 100%;
  margin-top: 8px;
  padding: 14px;
  font-size: 15px;
  font-weight: 700;
  color: #ff8080;
  background: transparent;
  border: 1px solid #d95757;
  border-radius: 12px;
  cursor: pointer;
}
.btn-sair:hover { background: #d95757; color: #fff; }
</style>
