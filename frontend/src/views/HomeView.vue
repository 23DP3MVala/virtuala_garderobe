<script setup>
import {ref, onMounted, onBeforeUnmount} from 'vue'
import { useRouter } from 'vue-router'
import homeImage from '../assets/garderobe.jpg'

const API_URL = import.meta.env.VITE_API_URL

const activeModal = ref(null)
const router = useRouter()

const loginEmail = ref('')
const loginPassword = ref('')

const registerName = ref('')
const registerEmail = ref('')
const registerPassword = ref('')

const message = ref('')

const loginLoading = ref(false)
const registerLoading = ref(false)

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
    const response = await fetch(`${API_URL}/api/login`, {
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
  if (registerLoading.value) {
    return
  }
  registerLoading.value=true
  message.value=''

  try {
    const response = await fetch(`${API_URL}/api/register`, {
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
      if (data.errors) {
        message.value = Object.values(data.errors).flat().join(' ')
      } else {
        message.value = data.message || 'Neizdevās izveidot kontu'
      }
      return
    }
    localStorage.setItem('token', data.token)
    localStorage.setItem('user', JSON.stringify(data.user))

    if (data.user.role === 'admin') {
      router.push('/admin')
    } else {
      router.push('/wardrobe')
    }

  } catch (error) {
    message.value = 'Neizdevās savienoties ar serveri'
  } finally {
    registerLoading.value = false
  }
}

// aizvērt logu ar Esc

const handleEscKey = (event) => {
  if (event.key === 'Escape') {
    closeModal()
  }
}

onMounted(() => {
  window.addEventListener('keydown', handleEscKey)
})

onBeforeUnmount(() => {
  window.removeEventListener('keydown', handleEscKey)
})
</script>

<template>
  <div class="home-page">
    <section class="content-side">
      <div class="main-card">
        <h2>Sāc lietot savu garderobi</h2>
        <p>Izveido kontu vai pieslēdzies, lai pārvaldītu savus apģērbus.</p>

        <div class="buttons">
          <button class="btn primary" @click="openModal('register')">
            Izveidot kontu
          </button>

          <button class="btn secondary" @click="openModal('login')">
            Pieslēgties
          </button>
        </div>
      </div>
    </section>

    <section class="image-side">
      <img :src="homeImage" alt="Stitch Style"/>
      <div class="image-overlay"></div>
      <div class="image-text">
        <h1>Stitch Style</h1>
        <p>Aizmirsti par ilgu domāšanu pie skapja – saglabā savus apģērbus digitāli, veido tērpu kombinācijas un plāno, ko vilksi katru dienu. Virtuālā garderobe palīdz ātri atrast piemērotāko apģērbu un gudrāk izmantot to, kas jau ir tavā skapī. </p>
      </div>
    </section>

    <div v-if="activeModal" class="modal-overlay" role="dialog" aria-modal="true" :aria-labelledby="activeModal === 'login' ? 'login-title' : 'register-title'" @click.self="closeModal">
      <div class="modal">
        <button class="close-btn" type="button" aria-label="Aizvērt logu" @click="closeModal">
          ×
        </button>

        <!-- LOGIN POPUP -->
        <div v-if="activeModal === 'login'">
          <h2 id="login-title">Pieslēgties</h2>
          <label for="login-email">E-pasts</label>
          <input id="login-email"
            v-model="loginEmail"
            type="email"
            autocomplete="email"
          />
          <label for="login-password">Parole</label>
          <input id="login-password"
            v-model="loginPassword"
            type="password"
            autocomplete="current-password"
          />

          <button class="submit-btn" type="button" @click="login">
            Pieslēgties
          </button>
        </div>

        <!-- REGISTER POPUP -->
        <div v-if="activeModal === 'register'">
          <h2 id="register-title">Izveidot kontu</h2>
          <label for="register-name">Vārds</label>
          <input id="register-name"
            v-model="registerName"
            type="text"
            autocomplete="name"
          />
          <label for="register-email">E-pasts</label>
          <input id="register-email"
            v-model="registerEmail"
            type="email"
            autocomplete="email"
          />
          <label for="register-password">Parole</label>
          <input id="register-password"
            v-model="registerPassword"
            type="password"
            autocomplete="new-password"
          />

          <button class="submit-btn"
          :disabled="registerLoading"
          @click="register">
            {{ registerLoading ? 'Veido kontu...' : 'Izveidot kontu' }}
          </button>
        </div>

        <p v-if="message" class="message" role="alert">
          {{ message }}
        </p>
      </div>
    </div>
  </div>
</template>

<style scoped>
.home-page {
  height: 100vh;
  width: 100%;
  display: grid;
  grid-template-columns: 55% 45%;
  overflow: hidden;
}

.content-side {
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px;
}

.image-side {
  position: relative;
  height: 100vh;
  overflow: hidden;
}

.image-side img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.image-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.65);
}

.image-text {
  position: absolute;
  color: white;
  z-index: 2;
  inset: 0;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  text-align: center;
  padding: 40px;
}

.image-text h1 {
  margin: 0 0 16px;
  font-size: 46px;
  line-height: 1.1;
}

.image-text p {
  margin: 0;
  max-width: 500px;
  font-size: 18px;
  line-height: 1.6;
  color: rgba(255, 255, 255, 0.9);
}

.main-card {
  width: 100%;
  max-width: 420px;
  padding: 35px;
  background: white;
  border-radius: 18px;
  text-align: center;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
}

.main-card h2 {
  margin: 0 0 12px;
  font-size: 30px;
}

.main-card p {
  color: #666;
  margin-bottom: 28px;
}

.buttons {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.btn {
  padding: 13px;
  border: none;
  border-radius: 10px;
  font-weight: bold;
  cursor: pointer;
}

.primary {
  background: #5f8ba1;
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
  z-index: 1000;
}

.modal {
  position: relative;
  width: 100%;
  max-width: 380px;
  background: white;
  padding: 30px;
  border-radius: 18px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18);
  z-index: 1001;
}

.modal h2 {
  margin-bottom: 20px;
  text-align: center;
}

.modal input {
  width: 100%;
  box-sizing: border-box;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 8px;
}

.modal label {
  display: block;
  margin: 10px 2px 5px;
  font-weight: 500;
  text-align: left;
}

.submit-btn {
  width: 100%;
  padding: 13px;
  border: none;
  border-radius: 10px;
  background: #5f8ba1;
  color: white;
  font-weight: bold;
  cursor: pointer;
  margin-top: 25px;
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

.submit-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

@media (max-width: 800px) {
  .home-page {
    height: auto;
    min-height: 100vh;
    grid-template-columns: 1fr;
    overflow: auto;
  }

  .image-side {
    order: -1;
    height: 45vh;
  }

  .content-side {
    height: auto;
    min-height: 55vh;
  }

  .image-text h1 {
    font-size: 34px;
  }

  .image-text p {
    font-size: 16px;
  }
}
</style>