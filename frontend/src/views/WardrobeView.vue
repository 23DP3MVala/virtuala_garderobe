<script setup>
import {useRouter} from 'vue-router'
import {computed, ref, onMounted} from 'vue'

const router = useRouter()

const user = JSON.parse(localStorage.getItem('user') || 'null')

const userName = computed(() => {
  return user?.name || 'Lietotāj'
})

const logout = () => {
  localStorage.removeItem('token')
  router.push('/')
}

const clothes = ref([])
const message = ref('')
const showAddForm = ref(false)
const showWardrobe = ref(false)

const category = ref('')
const colors = ref('')
const material = ref('')
const brand = ref('')
const season = ref('')
const purchaseDate = ref('')
const image = ref(null)

const showOutfitForm = ref(false)
const showOutfits = ref(false)

const outfits = ref([])
const outfitName = ref('')
const selectedClothingIds = ref([])

const filterCategory = ref('')
const filterColor = ref('')
const filterMaterial = ref('')
const filterBrand = ref('')
const filterSeason = ref('')
const showFilters = ref(false)

const toggleFilters = () => {
  showFilters.value = !showFilters.value
}

const token = localStorage.getItem('token')

const handleImageChange = (event) => {
  image.value = event.target.files[0]
}

const fetchClothes = async () => {
  try {
    const response = await fetch('http://localhost:8000/api/clothes', {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json'
      }
    })

    const data = await response.json()

    if (!response.ok) {
      message.value = data.message || 'Neizdevās ielādēt apģērbus'
      return
    }

    clothes.value = data.clothes
  } catch (error) {
    message.value = 'Neizdevās savienoties ar serveri'
  }
}

const addClothing = async () => {
  message.value = ''

  const formData = new FormData()

  formData.append('category', category.value)

  const colorArray = colors.value
    .split(',')
    .map((color) => color.trim())
    .filter((color) => color.length > 0)

  colorArray.forEach((color) => {
    formData.append('colors[]', color)
  })

  if (material.value) {
    formData.append('material', material.value)
  }

  if (brand.value) {
    formData.append('brand', brand.value)
  }

  if (season.value) {
    formData.append('season', season.value)
  }

  if (purchaseDate.value) {
    formData.append('purchase_date', purchaseDate.value)
  }

  if (image.value) {
    formData.append('image', image.value)
  }

  try {
    const response = await fetch('http://localhost:8000/api/clothes', {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json'
      },
      body: formData
    })

    const data = await response.json()

    if (!response.ok) {
      if (data.errors) {
        message.value = Object.values(data.errors).flat().join(' ')
      } else {
        message.value = data.message || 'Neizdevās pievienot apģērbu'
      }

      return
    }

    clothes.value.unshift(data.clothing)

    category.value = ''
    colors.value = ''
    material.value = ''
    brand.value = ''
    season.value = ''
    purchaseDate.value = ''
    image.value = null
    showAddForm.value = false

    message.value = 'Apģērbs veiksmīgi pievienots'
  } catch (error) {
    message.value = 'Neizdevās savienoties ar serveri'
  }
}

const deleteClothing = async (id) => {
  const confirmDelete = confirm('Vai tiešām vēlies dzēst šo apģērbu?')

  if (!confirmDelete) {
    return
  }

  try {
    const response = await fetch(`http://localhost:8000/api/clothes/${id}`, {
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json'
      }
    })

    const data = await response.json()

    if (!response.ok) {
      message.value = data.message || 'Neizdevās dzēst apģērbu'
      return
    }

    clothes.value = clothes.value.filter((item) => item.id !== id)
    message.value = 'Apģērbs izdzēsts'
  } catch (error) {
    message.value = 'Neizdevās savienoties ar serveri'
  }
}

const toggleAddForm = () => {
  showAddForm.value = !showAddForm.value
  message.value = ''
  showWardrobe.value = false
  showFilters.value = false
  showOutfitForm.value = false
  showOutfits.value = false
}

const toggleWardrobe = () => {
  showWardrobe.value = !showWardrobe.value

  if (showWardrobe.value) {
    showAddForm.value = false
    showOutfitForm.value = false
    showOutfits.value = false
    fetchClothes()
  } else {
    showFilters.value = false
  }
}

const formatDate = (date) => {
  if (!date) {
    return ''
  }

  return new Date(date).toLocaleDateString('lv-LV')
}

const toggleOutfitForm = () => {
  showOutfitForm.value = !showOutfitForm.value
  showAddForm.value = false
  showWardrobe.value = false
  showOutfits.value = false

  if (showOutfitForm.value) {
    fetchClothes()
  }
}

const fetchOutfits = async () => {
  try {
    const response = await fetch('http://localhost:8000/api/outfits', {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
      },
    })

    const data = await response.json()

    if (!response.ok) {
      message.value = data.message || 'Neizdevās ielādēt tērpus'
      return
    }

    outfits.value = data.outfits
  } catch (error) {
    message.value = 'Neizdevās savienoties ar serveri'
  }
}

const addOutfit = async () => {
  message.value = ''

  try {
    const response = await fetch('http://localhost:8000/api/outfits', {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({
        name: outfitName.value,
        clothing_ids: selectedClothingIds.value,
      }),
    })

    const data = await response.json()

    if (!response.ok) {
      if (data.errors) {
        message.value = Object.values(data.errors).flat().join(' ')
      } else {
        message.value = data.message || 'Neizdevās izveidot tērpu'
      }

      return
    }

    outfits.value.unshift(data.outfit)

    outfitName.value = ''
    selectedClothingIds.value = []
    showOutfitForm.value = false

    message.value = 'Tērps veiksmīgi izveidots'
  } catch (error) {
    message.value = 'Neizdevās savienoties ar serveri'
  }
}

const toggleOutfits = () => {
  showOutfits.value = !showOutfits.value
  showAddForm.value = false
  showWardrobe.value = false
  showOutfitForm.value = false

  if (showOutfits.value) {
    fetchOutfits()
  }
}

const deleteOutfit = async (id) => {
  const confirmDelete = confirm('Vai tiešām vēlies dzēst šo tērpu?')

  if (!confirmDelete) {
    return
  }

  try {
    const response = await fetch(`http://localhost:8000/api/outfits/${id}`, {
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
      },
    })

    const data = await response.json()

    if (!response.ok) {
      message.value = data.message || 'Neizdevās dzēst tērpu'
      return
    }

    outfits.value = outfits.value.filter((outfit) => outfit.id !== id)
    message.value = 'Tērps izdzēsts'
  } catch (error) {
    message.value = 'Neizdevās savienoties ar serveri'
  }
}

onMounted(() => {
  fetchClothes()
  fetchOutfits()
})

const filteredClothes = computed(() => {
  return clothes.value.filter((item) => {
    const matchesCategory =
      !filterCategory.value || item.category === filterCategory.value

    const matchesColor =
      !filterColor.value ||
      (
        Array.isArray(item.colors) &&
        item.colors.some((color) =>
          color.toLowerCase().includes(filterColor.value.toLowerCase())
        )
      )

    const matchesMaterial =
      !filterMaterial.value ||
      (item.material &&
        item.material.toLowerCase().includes(filterMaterial.value.toLowerCase()))

    const matchesBrand =
      !filterBrand.value ||
      (item.brand &&
        item.brand.toLowerCase().includes(filterBrand.value.toLowerCase()))

    const matchesSeason =
      !filterSeason.value || item.season === filterSeason.value

    return (
      matchesCategory &&
      matchesColor &&
      matchesMaterial &&
      matchesBrand &&
      matchesSeason
    )
  })
})

const clearFilters = () => {
  filterCategory.value = ''
  filterColor.value = ''
  filterMaterial.value = ''
  filterBrand.value = ''
  filterSeason.value = ''
}

const clothingCount = computed(() => {
  return clothes.value.length
})

const outfitCount = computed(() => {
  return outfits.value.length
})

const categoryCount = computed(() => {
  const categories = clothes.value
    .map((item) => item.category)
    .filter((category) => category)

  return new Set(categories).size
})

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
        <h2>{{ userName }}, sveicināti garderobē!</h2>
        <p>
          Šeit vari pievienot apģērbus, sakārtot tos pēc kategorijām
          un veidot apģērbu kombinācijas.
        </p>
      </section>

      <section class="stats-grid">
        <div class="stat-card">
          <h3>{{clothingCount}}</h3>
          <p>Apģērbi</p>
        </div>

        <div class="stat-card">
          <h3>{{outfitCount}}</h3>
          <p>Komplekti</p>
        </div>

        <div class="stat-card">
          <h3>{{categoryCount}}</h3>
          <p>Kategorijas</p>
        </div>
      </section>

      <section class="actions">
        <button class="action-btn" @click="toggleWardrobe">
          {{ showWardrobe ? 'Paslēpt garderobi' : 'Apskatīt garderobi' }}
        </button>     
        <button class="action-btn" @click="toggleAddForm">
          Pievienot apģērbu
        </button>
        <button class="action-btn" @click="toggleOutfits">
          {{ showOutfits ? 'Paslēpt tērpus' : 'Apskatīt tērpus' }}
        </button>
        <button class="action-btn" @click="toggleOutfitForm">
          Izveidot tērpu
        </button>
 
        </section>
      <section v-if="showAddForm" class="add-card">
        <h2>Pievienot apģērbu</h2>

        <label>
          Attēls
          <input type="file" accept="image/*" @change="handleImageChange" />
        </label>

        <label>
          Kategorija *
          <select v-model="category">
            <option value="">Izvēlies kategoriju</option>
            <option value="Krekls">Krekls</option>
            <option value="Bikses">Bikses</option>
            <option value="Kleita">Kleita</option>
            <option value="Jaka">Jaka</option>
            <option value="Apavi">Apavi</option>
            <option value="Aksesuārs">Aksesuārs</option>
          </select>
        </label>

        <label>
          Krāsa / krāsas *
          <input v-model="colors" type="text" placeholder="Piemēram: melna, balta" />
        </label>

        <label>
          Materiāls
          <input v-model="material" type="text" placeholder="Piemēram: kokvilna" />
        </label>

        <label>
          Zīmols
          <input v-model="brand" type="text" placeholder="Piemēram: Zara" />
        </label>

        <label>
          Gadalaiks
          <select v-model="season">
            <option value="">Nav norādīts</option>
            <option value="Pavasaris">Pavasaris</option>
            <option value="Vasara">Vasara</option>
            <option value="Rudens">Rudens</option>
            <option value="Ziema">Ziema</option>
            <option value="Visi gadalaiki">Visi gadalaiki</option>
          </select>
        </label>

        <label>
          Iegādes datums
          <input v-model="purchaseDate" type="date" />
        </label>

        <button class="save-btn" @click="addClothing">
          Saglabāt
        </button>

        <p v-if="message" class="message">
          {{ message }}
        </p>
      </section>

      <section v-if="showOutfitForm" class="add-card">
        <h2>Izveidot tērpu</h2>

        <label>
          Tērpa nosaukums *
          <input
            v-model="outfitName"
            type="text"
            placeholder="Piemēram: Vasaras tērps"
          />
        </label>

        <div class="clothing-select-list">
          <h3>Izvēlies apģērbus *</h3>

          <p v-if="clothes.length === 0" class="empty-message">
            Vispirms pievieno apģērbus garderobei.
          </p>

          <label
            v-for="item in clothes"
            :key="item.id"
            class="checkbox-card"
          >
            <input
              v-model="selectedClothingIds"
              type="checkbox"
              :value="item.id"
            />

            <span>
              {{ item.category }}
              <small v-if="item.brand"> — {{ item.brand }}</small>
              <small v-if="item.colors"> ({{ Array.isArray(item.colors) ? item.colors.join(', ') : item.colors }})</small>
            </span>
          </label>
        </div>

        <button class="save-btn" @click="addOutfit">
          Saglabāt tērpu
        </button>

        <p v-if="message" class="message">
          {{ message }}
        </p>
      </section> 

      <button
        v-if="showWardrobe"
        class="filter-toggle-btn"
        @click="toggleFilters"
      >
        {{ showFilters ? 'Paslēpt filtrus' : 'Filtrēt apģērbu' }}
      </button>     

      <section v-if="showWardrobe && showFilters" class="filter-card">
        <div class="filters-grid">
          <label>
            Kategorija
            <select v-model="filterCategory">
              <option value="">Visas kategorijas</option>
              <option value="Krekls">Krekls</option>
              <option value="Bikses">Bikses</option>
              <option value="Kleita">Kleita</option>
              <option value="Jaka">Jaka</option>
              <option value="Apavi">Apavi</option>
              <option value="Aksesuārs">Aksesuārs</option>
            </select>
          </label>

          <label>
            Krāsa
            <input
              v-model="filterColor"
              type="text"
              placeholder="Piemēram: melns"
            />
          </label>

          <label>
            Materiāls
            <input
              v-model="filterMaterial"
              type="text"
              placeholder="Piemēram: kokvilna"
            />
          </label>

          <label>
            Zīmols
            <input
              v-model="filterBrand"
              type="text"
              placeholder="Piemēram: Zara"
            />
          </label>

          <label>
            Gadalaiks
            <select v-model="filterSeason">
              <option value="">Visi gadalaiki</option>
              <option value="Pavasaris">Pavasaris</option>
              <option value="Vasara">Vasara</option>
              <option value="Rudens">Rudens</option>
              <option value="Ziema">Ziema</option>
              <option value="Visi gadalaiki">Visi gadalaiki</option>
            </select>
          </label>
        </div>

        <button class="clear-btn" @click="clearFilters">
          Notīrīt filtrus
        </button>
      </section>

      <section v-if="showWardrobe" class="clothes-grid">
        <div
          v-for="item in filteredClothes"
          :key="item.id"
          class="clothing-card"
        >
          <img
            v-if="item.image"
            :src="`http://localhost:8000/storage/${item.image}`"
            alt="Apģērba attēls"
          />

          <div v-else class="no-image">
            Nav attēla
          </div>

          <h3>{{ item.category }}</h3>

          <p>
            <strong>Krāsa:</strong>
            {{ Array.isArray(item.colors) ? item.colors.join(', ') : item.colors }}
          </p>

          <p v-if="item.material">
            <strong>Materiāls:</strong> {{ item.material }}
          </p>

          <p v-if="item.brand">
            <strong>Zīmols:</strong> {{ item.brand }}
          </p>

          <p v-if="item.season">
            <strong>Gadalaiks:</strong> {{ item.season }}
          </p>

          <p v-if="item.purchase_date">
            <strong>Iegādes datums:</strong> {{ formatDate(item.purchase_date) }}
          </p>

          <button class="delete-btn" @click="deleteClothing(item.id)">
            Dzēst
          </button>
        </div>
      </section>

      <p v-if="showWardrobe && clothes.length === 0" class="empty-message">
        Garderobē vēl nav pievienots neviens apģērbs.
      </p>

      <p v-if="showWardrobe && clothes.length > 0 && filteredClothes.length === 0" class="empty-message">
        Netika atrasts neviens apģērbs pēc izvēlētajiem filtriem.
      </p>

      <section v-if="showOutfits" class="outfits-grid">
      <div
        v-for="outfit in outfits"
        :key="outfit.id"
        class="outfit-card"
      >
        <h3>{{ outfit.name }}</h3>

        <p>
          <strong>Apģērbu skaits:</strong> {{ outfit.clothes.length }}
        </p>

        <ul>
          <li
            v-for="item in outfit.clothes"
            :key="item.id"
          >
            {{ item.category }}
            <span v-if="item.brand"> — {{ item.brand }}</span>
          </li>
        </ul>

        <button class="delete-btn" @click="deleteOutfit(outfit.id)">
          Dzēst tērpu
        </button>
      </div>
    </section>

    <p v-if="showOutfits && outfits.length === 0" class="empty-message">
      Vēl nav izveidots neviens tērps.
    </p>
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
  max-width: 1000px;
  margin: 25px auto;
  display: flex;
  gap: 15px;
  flex-wrap: wrap;
}

.action-btn {
  padding: 13px 20px;
  border: none;
  border-radius: 10px;
  background: white;
  color: #222;
  font-weight: bold;
  cursor: pointer;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
}

.action-btn:hover,
.logout-btn:hover {
  opacity: 0.85;
}

.add-card {
  max-width: 430px;
  margin: 25px auto;
  background: white;
  padding: 30px;
  border-radius: 18px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.add-card h2 {
  margin-top: 0;
}

.add-card label {
  display: flex;
  flex-direction: column;
  gap: 6px;
  font-weight: bold;
}

.add-card input,
.add-card select {
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 10px;
}

.save-btn {
  margin-top: 10px;
  padding: 13px 20px;
  border: none;
  border-radius: 10px;
  background: #222;
  color: white;
  font-weight: bold;
  cursor: pointer;
}

.save-btn:hover {
  opacity: 0.85;
}

.clothes-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
  gap: 20px;
  margin-top: 25px;
  align-items: start;
}

.clothing-card {
  background: white;
  padding: 18px;
  border-radius: 18px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  align-self: start;
}

.clothing-card img {
  width: 100%;
  height: 210px;
  object-fit: cover;
  border-radius: 14px;
  margin-bottom: 12px;
}

.no-image {
  height: 210px;
  border-radius: 14px;
  background: #eaeaea;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #777;
  margin-bottom: 12px;
}

.clothing-card h3 {
  margin: 8px 0 12px;
}

.clothing-card p {
  margin: 6px 0;
  color: #555;
}

.delete-btn {
  margin-top: 12px;
  width: 100%;
  padding: 11px;
  border: none;
  border-radius: 10px;
  background: #d93025;
  color: white;
  font-weight: bold;
  cursor: pointer;
}

.message {
  color: #444;
  margin: 0;
}

.empty-message {
  max-width: 1000px;
  margin: 20px auto;
  padding: 20px;
  background: white;
  border-radius: 14px;
  text-align: center;
  color: #666;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
}

.clothing-select-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.clothing-select-list h3 {
  margin: 5px 0;
}

.checkbox-card {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 10px;
  padding: 12px;
  background: #f4f4f4;
  border-radius: 10px;
  font-weight: normal;
}

.checkbox-card input {
  width: auto;
}

.checkbox-card small {
  color: #666;
}

.outfits-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
  gap: 20px;
  margin-top: 25px;
  align-items: start;
}

.outfit-card {
  background: white;
  padding: 18px;
  border-radius: 18px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  align-self: start;
}

.outfit-card h3 {
  margin-top: 0;
}

.outfit-card ul {
  padding-left: 20px;
  color: #555;
}

.outfit-card li {
  margin-bottom: 6px;
}

.filter-card {
  background: white;
  padding: 24px;
  border-radius: 18px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  margin: 25px 0;
}

.filter-card h2 {
  margin-top: 0;
}

.filters-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
  gap: 14px;
}

.filters-grid label {
  display: flex;
  flex-direction: column;
  gap: 6px;
  font-weight: bold;
}

.filters-grid input,
.filters-grid select {
  padding: 11px;
  border: 1px solid #ccc;
  border-radius: 10px;
}

.clear-btn {
  margin-top: 18px;
  padding: 11px 18px;
  border: none;
  border-radius: 10px;
  background: #eaeaea;
  color: #222;
  font-weight: bold;
  cursor: pointer;
}

.clear-btn:hover {
  opacity: 0.85;
}

.filter-toggle-btn {
  margin: 20px 0 0;
  padding: 12px 20px;
  border: none;
  border-radius: 10px;
  background: #eaeaea;
  color: #222;
  font-weight: bold;
  cursor: pointer;
}

.filter-toggle-btn:hover {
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