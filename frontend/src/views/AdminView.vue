<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const API_URL = import.meta.env.VITE_API_URL

const router = useRouter()

const users = ref([])
const search = ref('')
const message = ref('')
const loading = ref(false)

const token = localStorage.getItem('token')

const filteredUsers = computed(() => {
  return users.value.filter((user) =>
    user.email.toLowerCase().includes(search.value.toLowerCase())
  )
})

const fetchUsers = async () => {
  loading.value = true
  message.value = ''

  try {
    const response = await fetch(`${API_URL}/api/admin/users`, {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json'
      }
    })

    const data = await response.json()

    if (!response.ok) {
      message.value = data.message || 'Neizdevās ielādēt lietotājus'
      return
    }

    users.value = data.users
  } catch (error) {
    message.value = 'Neizdevās savienoties ar serveri'
  } finally {
    loading.value = false
  }
}

const deleteUser = async (userId) => {
  const confirmDelete = confirm('Vai tiešām vēlies dzēst šo lietotāju?')

  if (!confirmDelete) {
    return
  }

  try {
    const response = await fetch(`${API_URL}/api/admin/users/${userId}`, {
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json'
      }
    })

    const data = await response.json()

    if (!response.ok) {
      message.value = data.message || 'Neizdevās dzēst lietotāju'
      return
    }

    users.value = users.value.filter((user) => user.id !== userId)
    message.value = 'Lietotājs veiksmīgi izdzēsts'
  } catch (error) {
    message.value = 'Neizdevās savienoties ar serveri'
  }
}

const makeAdmin = async (userId) => {
  try {
    const response = await fetch(`${API_URL}/api/admin/users/${userId}/make-admin`, {
      method: 'PATCH',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json'
      }
    })

    const data = await response.json()

    if (!response.ok) {
      message.value = data.message || 'Neizdevās piešķirt administratora tiesības'
      return
    }

    users.value = users.value.map((user) => {
      if (user.id === userId) {
        return {
          ...user,
          role: 'admin'
        }
      }

      return user
    })

    message.value = 'Lietotājam piešķirtas administratora tiesības'
  } catch (error) {
    message.value = 'Neizdevās savienoties ar serveri'
  }
}

const logout = () => {
  localStorage.removeItem('token')
  localStorage.removeItem('user')
  router.push('/')
}

onMounted(() => {
  if (!token) {
    router.push('/')
    return
  }

  fetchUsers()
})
</script>

<template>
  <div class="admin-page">
    <header class="admin-header">
      <div>
        <h1>Administratora panelis</h1>
        <p>Lietotāju pārvaldība</p>
      </div>

      <button class="logout-btn" @click="logout">
        Iziet
      </button>
    </header>

    <main class="admin-content">
      <section class="card">
        <div class="top-row">
          <h2>Lietotāji</h2>

          <input
            v-model="search"
            class="search-input"
            type="text"
            placeholder="Meklēt pēc e-pasta..."
          />
        </div>

        <p v-if="message" class="message">
          {{ message }}
        </p>

        <p v-if="loading" class="loading">
          Ielādē lietotājus...
        </p>

        <div v-if="!loading" class="user-list">
          <div
            v-for="user in filteredUsers"
            :key="user.id"
            class="user-row"
          >
            <div class="user-info">
              <strong>{{ user.email }}</strong>
              <span>{{ user.role }}</span>
            </div>

            <div class="actions">
              <button
                class="delete-btn"
                @click="deleteUser(user.id)"
              >
                Dzēst
              </button>

              <button
                class="admin-btn"
                :disabled="user.role === 'admin'"
                @click="makeAdmin(user.id)"
              >
                Pievienot administratoru
              </button>
            </div>
          </div>

          <p v-if="filteredUsers.length === 0" class="empty">
            Lietotāji netika atrasti.
          </p>
        </div>
      </section>
    </main>
  </div>
</template>

<style scoped>
.admin-page {
  min-height: 100vh;
}

.admin-header {
  background: white;
  padding: 28px 50px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
}

.admin-header h1 {
  margin: 0;
  font-size: 30px;
}

.admin-header p {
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

.admin-content {
  max-width: 1000px;
  margin: 40px auto;
  padding: 0 20px;
}

.card {
  background: white;
  padding: 30px;
  border-radius: 18px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
}

.top-row {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  align-items: center;
  margin-bottom: 20px;
}

.top-row h2 {
  margin: 0;
}

.search-input {
  width: 100%;
  max-width: 360px;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 10px;
}

.message {
  padding: 12px;
  background: #f1f1f1;
  border-radius: 10px;
  color: #333;
}

.loading,
.empty {
  color: #666;
}

.user-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.user-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 18px;
  padding: 16px;
  border: 1px solid #e5e5e5;
  border-radius: 14px;
}

.user-info {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.user-info span {
  color: #666;
  font-size: 14px;
}

.actions {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.actions button {
  padding: 10px 14px;
  border: none;
  border-radius: 9px;
  font-weight: bold;
  cursor: pointer;
}

.delete-btn {
  background: #d93025;
  color: white;
}

.admin-btn {
  background: #222;
  color: white;
}

.admin-btn:disabled {
  background: #bdbdbd;
  cursor: not-allowed;
}

button:hover:not(:disabled) {
  opacity: 0.85;
}

@media (max-width: 700px) {
  .admin-header {
    padding: 24px;
    flex-direction: column;
    align-items: flex-start;
    gap: 18px;
  }

  .top-row {
    flex-direction: column;
    align-items: stretch;
  }

  .search-input {
    max-width: none;
  }

  .user-row {
    flex-direction: column;
    align-items: stretch;
  }

  .actions {
    flex-direction: column;
  }
}
</style>