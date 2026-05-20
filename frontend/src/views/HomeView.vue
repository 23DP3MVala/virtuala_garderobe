<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const activeModal = ref(null)
const router = useRouter()

const loginEmail = ref('')
const loginPassword = ref('')

const registerName = ref('')
const registerEmail = ref('')
const registerPassword = ref('')

const message = ref('')

const openModal = (modalName) => {
  activeModal.value = modalName
  message.value = ''
}

const closeModal = () => {
  activeModal.value = null
  message.value = ''

  loginEmail.value = ''
  loginPassword.value = ''

  registerName.value = ''
  registerEmail.value = ''
  registerPassword.value = ''
}

const login = async () => {
  try {
    const response = await fetch('http://localhost:8000/api/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        email: loginEmail.value,
        password: loginPassword.value
      })
    })

    const data = await response.json()
    console.log('LOGIN DATA:', data)
    console.log('USER DATA:', data.user)

    if (!response.ok) {
      message.value = data.message || 'Neizdevās pieslēgties'
      return
    }

    localStorage.setItem('token', data.token)
    localStorage.setItem('user', JSON.stringify(data.user))
    console.log('LOCAL STORAGE USER:', localStorage.getItem('user'))

    message.value = 'Veiksmīgi pieslēdzies!'

    if (data.user.role === 'admin') {
        router.push('/admin')
    } else {
      router.push('/wardrobe')
    }

  } catch (error) {
    message.value = 'Neizdevās savienoties ar serveri'
  }
}

const register = async () => {
  try {
    const response = await fetch('http://localhost:8000/api/register', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        name: registerName.value,
        email: registerEmail.value,
        password: registerPassword.value
      })
    })

    const data = await response.json()

    if (!response.ok) {
      message.value = data.message || 'Neizdevās izveidot kontu'
      return
    }    

  } catch (error) {
    message.value = 'Neizdevās savienoties ar serveri'
  }
}
</script>

<template>
  <div class="home-page">
    <div class="main-card">
      <h1>Virtuālā garderobe</h1>
      <p>Izveido savu digitālo garderobi un pārvaldi apģērbu vienuviet.</p>

      <div class="buttons">
        <button class="btn primary" @click="openModal('register')">
          Izveidot kontu
        </button>

        <button class="btn secondary" @click="openModal('login')">
          Pieslēgties
        </button>
      </div>
    </div>

    <div v-if="activeModal" class="modal-overlay" @click.self="closeModal">
      <div class="modal">
        <button class="close-btn" @click="closeModal">
          ×
        </button>

        <!-- LOGIN POPUP -->
        <div v-if="activeModal === 'login'">
          <h2>Pieslēgties</h2>

          <input
            v-model="loginEmail"
            type="email"
            placeholder="E-pasts"
          />

          <input
            v-model="loginPassword"
            type="password"
            placeholder="Parole"
          />

          <button class="submit-btn" @click="login">
            Pieslēgties
          </button>
        </div>

        <!-- REGISTER POPUP -->
        <div v-if="activeModal === 'register'">
          <h2>Izveidot kontu</h2>

          <input
            v-model="registerName"
            type="text"
            placeholder="Vārds"
          />

          <input
            v-model="registerEmail"
            type="email"
            placeholder="E-pasts"
          />

          <input
            v-model="registerPassword"
            type="password"
            placeholder="Parole"
          />

          <button class="submit-btn" @click="register">
            Izveidot kontu
          </button>
        </div>

        <p v-if="message" class="message">
          {{ message }}
        </p>
      </div>
    </div>
  </div>
</template>

<style scoped>
.home-page {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

.main-card {
  width: 100%;
  max-width: 430px;
  padding: 35px;
  background: white;
  border-radius: 18px;
  text-align: center;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
}

h1 {
  margin-bottom: 12px;
  font-size: 32px;
}

p {
  color: #666;
  margin-bottom: 28px;
}

.buttons {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.btn,
.submit-btn {
  padding: 13px;
  border: none;
  border-radius: 10px;
  font-weight: bold;
  cursor: pointer;
}

.primary,
.submit-btn {
  background: #222;
  color: white;
}

.secondary {
  background: #eaeaea;
  color: #222;
}

.btn:hover,
.submit-btn:hover,
.close-btn:hover {
  opacity: 0.85;
}

/* Popup background */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.45);
  display: flex;
  justify-content: center;
  align-items: center;
}

/* Popup box */
.modal {
  position: relative;
  width: 100%;
  max-width: 380px;
  background: white;
  padding: 30px;
  border-radius: 18px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18);
}

.modal h2 {
  margin-bottom: 20px;
  text-align: center;
}

.modal input {
  width: 100%;
  box-sizing: border-box;
  padding: 12px;
  margin-bottom: 12px;
  border: 1px solid #ccc;
  border-radius: 8px;
}

.submit-btn {
  width: 100%;
  margin-top: 5px;
}

.close-btn {
  position: absolute;
  top: 12px;
  right: 16px;
  background: none;
  border: none;
  font-size: 28px;
  cursor: pointer;
}

.message {
  margin-top: 15px;
  margin-bottom: 0;
  text-align: center;
  color: #444;
}
</style>