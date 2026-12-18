<template>
  
  <header class="topbar">
    <div class="logo">Nutri<span><img src="/logo.png" alt="logo" class="foto"></span></div>

    <router-link to="/perfil" class="avatar" title="Perfil" aria-label="Perfil">
      <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z" />
      </svg>
    </router-link>
  </header>

  <!-- Barra de abas fixa na parte de baixo -->
  <nav class="barra" aria-label="Navegação principal">
    <router-link
      v-for="item in itens"
      :key="item.to"
      :to="item.to"
      class="aba"
      :style="{ '--cor': item.cor }"
      :title="item.rotulo"
    >
      <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path :d="item.icone" />
      </svg>
      <span class="rotulo">{{ item.rotulo }}</span>
    </router-link>
  </nav>
</template>

<script setup>

const itens = [
  { to: '/dashboard', rotulo: 'Dashboard', cor: '#7ED957', icone: 'M3 11l9-8 9 8v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z' },
  { to: '/dieta', rotulo: 'Dieta', cor: '#ff7ac6', icone: 'M5 3v7a2 2 0 0 0 2 2v9M9 3v7a2 2 0 0 1-2 2M17 3c-2 2-3 5-3 8h3v10' },
  { to: '/treino', rotulo: 'Treinos', cor: '#a78bfa', icone: 'M6 7v10M3 9v6M18 7v10M21 9v6M6 12h12' },
  { to: '/buscar', rotulo: 'Buscar', cor: '#ffb347', icone: 'M21 21l-4.3-4.3M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16z' },
  { to: '/loja', rotulo: 'Loja', cor: '#6cc7ff', icone: 'M3 9l1-5h16l1 5M3 9v11h18V9M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0M9 20v-6h6v6' },
]
</script>



<style scoped>
/* ---------- Cabeçalho ---------- */
.topbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 14px 20px;
  background: #000;
  border-bottom: 1px solid var(--border, #26301f);
}
.logo { font-size: 22px; font-weight: 800; }
.foto {
  width: 24px;
  height: 24px;
  object-fit: cover;
  border-radius: 50%;
}
.avatar {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 38px;
  height: 38px;
  color: var(--text-muted, #9a9a9a);
  border: 1px solid var(--border, #26301f);
  border-radius: 50%;
  text-decoration: none;
  transition: color 0.2s, border-color 0.2s, background 0.2s;
}
.avatar:hover,
.avatar.router-link-active {
  color: var(--green, #7ED957);
  border-color: var(--green, #7ED957);
  background: rgba(126, 217, 87, 0.12);
}

/* ---------- Barra de abas ---------- */
.barra {
  position: fixed;
  left: 50%;
  bottom: 14px;
  transform: translateX(-50%);
  z-index: 50;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 4px;
  width: min(520px, calc(100% - 24px));
  padding: 10px 12px;
  background: #1f2320;
  border: 1px solid var(--border, #26301f);
  border-radius: 28px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.45);
}

.aba {
  display: flex;
  align-items: center;
  padding: 12px;
  border-radius: 999px;
  color: var(--text-muted, #9a9a9a);
  text-decoration: none;
  transition: background 0.25s, color 0.25s, padding 0.25s;
}
.aba svg { flex-shrink: 0; }
.aba:hover { color: var(--text, #e9e9e9); }

/* O nome fica escondido e "abre" só na aba ativa */
.rotulo {
  max-width: 0;
  margin-left: 0;
  opacity: 0;
  overflow: hidden;
  white-space: nowrap;
  font-size: 14px;
  font-weight: 700;
  transition: max-width 0.3s ease, margin-left 0.3s ease, opacity 0.2s ease;
}

.aba.router-link-active {
  padding: 12px 18px;
  color: var(--cor);
  background: color-mix(in srgb, var(--cor) 18%, transparent);
}
.aba.router-link-active .rotulo {
  max-width: 110px;
  margin-left: 8px;
  opacity: 1;
}


@media (max-width: 400px) {
  .aba { padding: 10px; }
  .aba.router-link-active { padding: 10px 14px; }
  .rotulo { font-size: 13px; }
}
</style>
