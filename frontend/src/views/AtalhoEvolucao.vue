<template>
  <router-link to="/evolucao" class="atalho-evolucao">
    <button type="button" class="btn-ME" @click="voltar">Ver Minha Evolução</button>
  </router-link>
</template>

<style scoped>
.btn-ME {
  margin-bottom: 16px;
  padding: 8px 14px;
  background: transparent;
  color: var(--text-muted, #46bd0f94);
  border: 1px solid var(--border, #2e5e0c);
  border-radius: 8px;
  font-size: 14px;
  cursor: pointer;
}
.btn-ME:hover { color: var(--green, #7ED957); border-color: var(--green, #7ED957); }
</style>
