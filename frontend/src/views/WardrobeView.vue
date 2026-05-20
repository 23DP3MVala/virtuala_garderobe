<script setup>
import { useRouter } from 'vue-router'
import { computed } from 'vue'

const router = useRouter()

const user = JSON.parse(localStorage.getItem('user') || 'null')

const userName = computed(() => {
  return user?.name || 'Lietotāj'
})

const logout = () => {
  localStorage.removeItem('token')
  router.push('/')
}
</script>

<template>
  <div class="wardrobe-page">
    <header class="header">
      <div>
        <h1>Mana virtuālā garderobe</h1>
        <p>Pārvaldi savus apģērbus, veido komplektus un plāno ikdienas izskatu.</p>
      </div>

      <button class="logout-btn" @click="logout">
        Iziet
      </button>
    </header>

    <main class="content">
      <section class="welcome-card">
        <h2>{{ userName }}, sveicināts garderobē!</h2>
        <p>
          Šeit vēlāk varēsi pievienot apģērbus, sakārtot tos pēc kategorijām
          un veidot apģērbu kombinācijas.
        </p>
      </section>

      <section class="stats-grid">
        <div class="stat-card">
          <h3>0</h3>
          <p>Apģērbi</p>
        </div>

        <div class="stat-card">
          <h3>0</h3>
          <p>Komplekti</p>
        </div>

        <div class="stat-card">
          <h3>0</h3>
          <p>Kategorijas</p>
        </div>
      </section>

      <section class="actions">
        <button>Pievienot apģērbu</button>
        <button>Izveidot komplektu</button>
        <button>Apskatīt garderobi</button>
      </section>
    </main>
  </div>
</template>

<style scoped>
.wardrobe-page {
  min-height: 100vh;
}

.header {
  background: white;
  padding: 28px 50px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
}

.header h1 {
  margin: 0;
  font-size: 30px;
}

.header p {
  margin: 8px 0 0;
  color: #666;
}

.logout-btn {
  padding: 11px 18px;
  border: none;
  border-radius: 10px;
  background: #222;
  color: white;
  font-weight: bold;
  cursor: pointer;
}

.content {
  max-width: 1000px;
  margin: 40px auto;
  padding: 0 20px;
}

.welcome-card {
  background: white;
  padding: 30px;
  border-radius: 18px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  margin-bottom: 25px;
}

.welcome-card h2 {
  margin-top: 0;
}

.welcome-card p {
  color: #666;
  line-height: 1.6;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
  margin-bottom: 25px;
}

.stat-card {
  background: white;
  padding: 25px;
  border-radius: 16px;
  text-align: center;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
}

.stat-card h3 {
  margin: 0;
  font-size: 36px;
}

.stat-card p {
  margin: 8px 0 0;
  color: #666;
}

.actions {
  display: flex;
  gap: 15px;
  flex-wrap: wrap;
}

.actions button {
  padding: 13px 20px;
  border: none;
  border-radius: 10px;
  background: white;
  font-weight: bold;
  cursor: pointer;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
}

.actions button:hover,
.logout-btn:hover {
  opacity: 0.85;
}

@media (max-width: 700px) {
  .header {
    padding: 24px;
    flex-direction: column;
    gap: 18px;
    align-items: flex-start;
  }

  .stats-grid {
    grid-template-columns: 1fr;
  }
}
</style>