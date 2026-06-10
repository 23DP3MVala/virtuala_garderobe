<script setup>
import {useRouter} from 'vue-router'
import {computed, ref, onMounted} from 'vue'

const API_URL = import.meta.env.VITE_API_URL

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
const showWardrobe = ref(true)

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

const showCalendar = ref(false)
const selectedYear = ref(new Date().getFullYear())
const selectedMonth = ref(new Date().getMonth())
const calendarEntries = ref([])
const selectedCalendarDate = ref('')
const showCalendarDayModal = ref(false)
const selectedCalendarClothingIds = ref([])
const showOutfitPicker = ref(false)
const calendarComment = ref('')

const showStatistics = ref(false)
const statisticsCalendarEntries = ref([])

const clearMessage = () => {
  message.value = ''
}

const toggleFilters = () => {
  showFilters.value = !showFilters.value
}

const token = localStorage.getItem('token')

const handleImageChange = (event) => {
  image.value = event.target.files[0]
}

const fetchClothes = async () => {
  try {
    const response = await fetch(`${API_URL}/api/clothes`, {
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

const openWardrobeView = () => {
  showWardrobe.value = true

  showAddForm.value = false
  showFilters.value = false
  showOutfitForm.value = false
  showOutfits.value = false
  showCalendar.value = false
  showStatistics.value = false

  clearMessage()

  fetchClothes()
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
    const response = await fetch(`${API_URL}/api/clothes`, {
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

    message.value = ''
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
    const response = await fetch(`${API_URL}/api/clothes/${id}`, {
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
  clearMessage()
  if (showAddForm.value) {
    openWardrobeView()
    return
  }
  showAddForm.value = true
  showWardrobe.value = false
  showFilters.value = false
  showOutfitForm.value = false
  showOutfits.value = false
  showStatistics.value = false
}

const toggleWardrobe = () => {
  showWardrobe.value = !showWardrobe.value

  showAddForm.value = false
  showOutfitForm.value = false
  showOutfits.value = false
  showCalendar.value = false
  showStatistics.value = false

  if (showWardrobe.value) {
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
  if (showOutfitForm.value) {
    openWardrobeView()
    return
  }
  showOutfitForm.value = true
  showWardrobe.value = false
  showAddForm.value = false
  showWardrobe.value = false
  showOutfits.value = false
  showStatistics.value = false

  fetchClothes()
}

const fetchOutfits = async () => {
  try {
    const response = await fetch(`${API_URL}/api/outfits`, {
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
    const response = await fetch(`${API_URL}/api/outfits`, {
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
  if (showOutfits.value) {
    openWardrobeView()
    return
  }
  showOutfits.value = true
  showWardrobe.value = false
  showAddForm.value = false
  showWardrobe.value = false
  showOutfitForm.value = false
  showStatistics.value = false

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
    const response = await fetch(`${API_URL}/api/outfits/${id}`, {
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

// kalendāra funkcijas

const today = new Date()

const monthNames = [
  'Janvāris',
  'Februāris',
  'Marts',
  'Aprīlis',
  'Maijs',
  'Jūnijs',
  'Jūlijs',
  'Augusts',
  'Septembris',
  'Oktobris',
  'Novembris',
  'Decembris'
]

const calendarTitle = computed(() => {
  return `${monthNames[selectedMonth.value]} ${selectedYear.value}`
})

const calendarDays = computed(() => {
  const days = []
  const todayDate = new Date()
  todayDate.setHours(0, 0, 0, 0)

  const daysInMonth = new Date(
    selectedYear.value,
    selectedMonth.value + 1,
    0
  ).getDate()

  for (let day = 1; day <= daysInMonth; day++) {
    const date = new Date(selectedYear.value, selectedMonth.value, day)
    const dateString = `${selectedYear.value}-${String(selectedMonth.value + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`

    const isFuture = date.setHours(0, 0, 0, 0) > todayDate.getTime()

    const entry = calendarEntries.value.find((entry) => {
      return entry.date?.slice(0, 10) === dateString
    })

    days.push({
      day,
      dateString,
      isFuture,
      entry,
    })
  }
  return days
})

const fetchCalendarEntries = async () => {
  try {
    const response = await fetch(
      `${API_URL}/api/calendar-entries?year=${selectedYear.value}&month=${selectedMonth.value + 1}`,
      {
        method: 'GET',
        headers: {
          Authorization: `Bearer ${token}`,
          Accept: 'application/json',
        },
      }
    )

    const data = await response.json()

    if (!response.ok) {
      message.value = data.message || 'Neizdevās ielādēt kalendāru'
      return
    }

    calendarEntries.value = data.entries
  } catch (error) {
    message.value = 'Neizdevās savienoties ar serveri'
  }
}

const fetchAllCalendarEntries = async () => {
  try {
    const response = await fetch(`${API_URL}/api/calendar-entries/all`, {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
      },
    })

    const data = await response.json()

    if (!response.ok) {
      message.value = data.message || 'Neizdevās ielādēt statistikas datus'
      return
    }

    statisticsCalendarEntries.value = data.entries
  } catch (error) {
    message.value = 'Neizdevās savienoties ar serveri'
  }
}

const toggleCalendar = () => {
  clearMessage()
  if (showCalendar.value) {
    openWardrobeView()
    return
  }
  showCalendar.value = true
  showWardrobe.value = false
  showAddForm.value = false
  showWardrobe.value = false
  showFilters.value = false
  showOutfitForm.value = false
  showOutfits.value = false
  showStatistics.value = false

  fetchClothes()
  fetchCalendarEntries()
  
}

const previousMonth = () => {
  if (selectedMonth.value === 0) {
    selectedMonth.value = 11
    selectedYear.value--
  } else {
    selectedMonth.value--
  }

  fetchCalendarEntries()
}

const nextMonth = () => {
  if (selectedMonth.value === 11) {
    selectedMonth.value = 0
    selectedYear.value++
  } else {
    selectedMonth.value++
  }

  fetchCalendarEntries()
}

const openCalendarDay = (date) => {
  clearMessage()
  selectedCalendarDate.value = date.dateString

  const existingEntry = date.entry

  if (existingEntry) {
    selectedCalendarClothingIds.value = existingEntry.clothes.map((item) => item.id)
    calendarComment.value = existingEntry.comment || ''
  } else {
    selectedCalendarClothingIds.value = []
    calendarComment.value = ''
  }

  showCalendarDayModal.value = true

  if (clothes.value.length === 0) {
    fetchClothes()
  }
}

const closeCalendarDayModal = () => {
  showCalendarDayModal.value = false
  selectedCalendarDate.value = ''
  selectedCalendarClothingIds.value = []
  showOutfitPicker.value = false
  calendarComment.value = ''
  message.value = ''
}

const saveCalendarDay = async () => {
  message.value = ''

  try {
    const response = await fetch(`${API_URL}/api/calendar-entries`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({
        date: selectedCalendarDate.value,
        clothing_ids: selectedCalendarClothingIds.value,
        comment: calendarComment.value,
      }),
    })

    const data = await response.json()

    if (!response.ok) {
      if (data.errors) {
        message.value = Object.values(data.errors).flat().join(' ')
      } else {
        message.value = data.message || 'Neizdevās saglabāt dienas tērpu'
      }

      return
    }

    const existingIndex = calendarEntries.value.findIndex((entry) => {
      return entry.date?.slice(0, 10) === data.entry.date.slice(0, 10)
    })

    if (existingIndex >= 0) {
      calendarEntries.value[existingIndex] = data.entry
    } else {
      calendarEntries.value.push(data.entry)
    }

    closeCalendarDayModal()
    message.value = 'Dienas tērps saglabāts'
  } catch (error) {
    message.value = 'Neizdevās savienoties ar serveri'
  }
}
const formatCalendarDate = (dateString) => {
  if (!dateString) {
    return ''
  }

  const date = new Date(dateString)

  return date.toLocaleDateString('lv-LV', {
    day: '2-digit',
    month: '2-digit'
  })
}

const toggleOutfitPicker = () => {
  showOutfitPicker.value = !showOutfitPicker.value

  if (showOutfitPicker.value && outfits.value.length === 0) {
    fetchOutfits()
  }
}

const addOutfitToCalendarDay = (outfit) => {
  const outfitClothingIds = outfit.clothes.map((item) => item.id)

  const combinedIds = [
    ...selectedCalendarClothingIds.value,
    ...outfitClothingIds
  ]

  selectedCalendarClothingIds.value = [...new Set(combinedIds)]

  message.value = `Tērps "${outfit.name}" pievienots dienai`
}

// statistika

const usedClothingIds = computed(() => {
  const ids = []

  calendarEntries.value.forEach((entry) => {
    entry.clothes.forEach((item) => {
      ids.push(item.id)
    })
  })

  return [...new Set(ids)]
})

const usedClothingCount = computed(() => {
  const allClothingIds = new Set(
    clothes.value.map((item) => Number(item.id))
  )

  const usedClothingIds = new Set()

  statisticsCalendarEntries.value.forEach((entry) => {
    const entryClothes = entry.clothes || []

    entryClothes.forEach((item) => {
      const clothingId = Number(item.id)

      if (allClothingIds.has(clothingId)) {
        usedClothingIds.add(clothingId)
      }
    })
  })

  return usedClothingIds.size
})

const wardrobeUsagePercent = computed(() => {
  const allClothingIds = new Set(
    clothes.value.map((item) => Number(item.id))
  )

  const usedClothingIds = new Set()

  statisticsCalendarEntries.value.forEach((entry) => {
    const entryClothes = entry.clothes || []

    entryClothes.forEach((item) => {
      const clothingId = Number(item.id)

      if (allClothingIds.has(clothingId)) {
        usedClothingIds.add(clothingId)
      }
    })
  })
  if (allClothingIds.size === 0) {
    return 0
  }

  return Math.round((usedClothingIds.size / allClothingIds.size) * 100)
})

const toggleStatistics = async () => {
  clearMessage()

  if (showStatistics.value) {
    openWardrobeView()
    return
  }

  showStatistics.value = true
  showWardrobe.value = false

  showAddForm.value = false
  showFilters.value = false
  showOutfitForm.value = false
  showOutfits.value = false
  showCalendar.value = false

  await fetchClothes()
  await fetchAllCalendarEntries()
}
</script>

<template>
  <div>
    <header class="header">
      <div>
        <h1>Stitch Style</h1>
        <p class="mobile-hide">Pārvaldi savus apģērbus, veido tērpus un plāno ikdienas izskatu.</p>
      </div>

      <button class="logout-btn" @click="logout">
        Iziet
      </button>
    </header>

    <main class="content">
      <section class="welcome-card">
        <h2>{{ userName }}, sveicināti garderobē!</h2>
        <p class="mobile-hide">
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
          <p>Tērpi</p>
        </div>

        <div class="stat-card">
          <h3>{{categoryCount}}</h3>
          <p>Kategorijas</p>
        </div>
      </section>

      <section class="actions">
        <button class="action-btn" :class="{active: showAddForm}" @click="toggleAddForm">
          Pievienot apģērbu
        </button>
        <button class="action-btn" :class="{active: showOutfits}" @click="toggleOutfits">
          {{ showOutfits ? 'Paslēpt tērpus' : 'Apskatīt tērpus' }}
        </button>
        <button class="action-btn" :class="{active: showOutfitForm}" @click="toggleOutfitForm">
          Izveidot tērpu
        </button>
        <button class="action-btn" :class="{active:showCalendar}" @click="toggleCalendar">
          {{ showCalendar ? 'Paslēpt kalendāru' : 'Kalendārs' }}
        </button>
        <button class="action-btn" :class="{active:showStatistics}" @click="toggleStatistics">
          {{ showStatistics ? 'Paslēpt statistiku' : 'Statistika' }}
        </button>
        <button
          v-if="showWardrobe"
          class="filter-toggle-btn"
          @click="toggleFilters"
        >
          {{ showFilters ? 'Paslēpt filtrus' : 'Filtrēt apģērbu' }}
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
              <option value="">Visi</option>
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
            :src="`${API_URL}/uploaded-images/${item.image}`"
            :alt="`${item.category} attēls`"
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

    <section v-if="showCalendar" class="calendar-card">
    <div class="calendar-header">
      <button class="month-btn" @click="previousMonth">
        ‹
      </button>

      <h2>{{ calendarTitle }}</h2>

      <button class="month-btn" @click="nextMonth">
        ›
      </button>
    </div>

    <div class="calendar-grid">
      <div
        v-for="date in calendarDays"
        :key="date.dateString"
        class="calendar-day"
        :class="{ future: date.isFuture }"
        @click="openCalendarDay(date)"
      >
        <span class="day-number">
          {{ date.day }}
        </span>

        <span v-if="!date.entry || date.entry.clothes.length === 0" class="plus">
          +
        </span>

        <span v-else class="calendar-count">
          {{ date.entry.clothes.length }}
        </span>
        <span
          v-if="date.entry && date.entry.comment"
          class="comment-indicator"
        >
          ✎
        </span>
      </div>
    </div>
    </section>

    <div
      v-if="showCalendarDayModal"
      class="modal-overlay"
      @click.self="closeCalendarDayModal"
    >
      <div class="calendar-modal">
        <button class="close-btn" @click="closeCalendarDayModal">
          ×
        </button>

        <h2>Apģērbi {{ formatCalendarDate(selectedCalendarDate) }}</h2>

        <button class="outfit-picker-btn" @click="toggleOutfitPicker">
          {{ showOutfitPicker ? 'Paslēpt tērpus' : 'Pievienot tērpu' }}
        </button>
        <div v-if="showOutfitPicker" class="outfit-picker">
          <p v-if="outfits.length === 0" class="empty-message">
            Vēl nav izveidots neviens tērps.
          </p>

          <div
            v-for="outfit in outfits"
            :key="outfit.id"
            class="outfit-picker-card"
          >
            <div>
              <strong>{{ outfit.name }}</strong>
              <p>{{ outfit.clothes.length }} apģērbi</p>
            </div>

            <button @click="addOutfitToCalendarDay(outfit)">
              Pievienot
            </button>
          </div>
        </div>

        <p v-if="clothes.length === 0" class="empty-message">
          Vispirms pievieno apģērbus garderobei.
        </p>

        <div class="calendar-clothing-list">
          <label
            v-for="item in clothes"
            :key="item.id"
            class="checkbox-card"
          >
            <input
              v-model="selectedCalendarClothingIds"
              type="checkbox"
              :value="item.id"
            />

            <span>
              {{ item.category }}
              <small v-if="item.brand"> — {{ item.brand }}</small>
              <small v-if="item.colors">
                ({{ Array.isArray(item.colors) ? item.colors.join(', ') : item.colors }})
              </small>
            </span>
          </label>
        </div>

        <label class="comment-label">
          Komentārs
          <textarea
            v-model="calendarComment"
            placeholder="Pievieno komentāru šai dienai..."
            rows="4"
          ></textarea>
        </label>

        <button class="save-btn" @click="saveCalendarDay">
          Saglabāt dienu
        </button>

        <p v-if="message" class="message">
          {{ message }}
        </p>
      </div>
    </div>
    <section v-if="showStatistics" class="statistics-card">
      <h2 class="mobile-hide">Garderobes statistika</h2>

      <p class="statistics-main">
        Tu lieto {{wardrobeUsagePercent}}% no savas garderobes.
      </p>

      <div class="statistics-grid">
        <div class="statistics-box">
          <h3>{{ clothes.length }}</h3>
          <p>Apģērbi kopā</p>
        </div>

        <div class="statistics-box">
          <h3>{{ usedClothingCount }}</h3>
          <p>Lietoti apģērbi</p>
        </div>

        <div class="statistics-box">
          <h3>{{ clothes.length - usedClothingCount }}</h3>
          <p>Nelietoti apģērbi</p>
        </div>
      </div>
    </section>
    </main>
  </div>
</template>

<style scoped>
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
  background: #507688;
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

.action-btn.active {
  background: #bdbdbd;
  color: #222;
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
  background: #507688;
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
  margin-top: 10px;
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
  padding: 12px 20px;
  border: none;
  border-radius: 10px;
  background: #507688;
  color: white;
  font-weight: bold;
  cursor: pointer;
}

.filter-toggle-btn:hover {
  opacity: 0.85;
}

.calendar-card {
  background: white;
  padding: 30px;
  border-radius: 18px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  margin-top: 25px;
}

.calendar-card h2 {
  margin-top: 0;
  margin-bottom: 22px;
  text-align: center;
}

.calendar-grid {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 14px;
}

.calendar-day {
  min-height: 100px;
  border: 1px solid #dcdcdc;
  border-radius: 14px;
  position: relative;
  color: #000;
  background: #fff;
  cursor: pointer;
  overflow: hidden;
}

.day-number {
  position: absolute;
  top: 12px;
  left: 14px;
  font-weight: bold;
  color: #000;
}

.plus {
  position: absolute;
  inset: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 34px;
  font-weight: bold;
  color: #000;
}

.calendar-day.future .comment-indicator {
  color: #aaa;
}

.calendar-day.future .day-number,
.calendar-day.future .plus {
  color: #aaa;
}

.calendar-header{
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 22px;
}

.calendar-header h2 {
  margin: 0;
}

.month-btn {
  width: 42px;
  height: 42px;
  border: none;
  border-radius: 50%;
  background: #222;
  color: white;
  font-size: 28px;
  cursor: pointer;
}

.month-btn:hover {
  opacity: 0.85;
}

.calendar-count {
  position: absolute;
  bottom: 10px;
  left: 10px;
  font-size: 14px;
  color: white;
  background: #222;
  border-radius: 50%;
  width: 28px;
  height: 28px;
  font-weight: bold;
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
  line-height: 1;
}

.calendar-day.future .calendar-count {
  color: white;
  background: #aaa;
}

.calendar-modal {
  position: relative;
  width: 100%;
  max-width: 480px;
  max-height: 85vh;
  background: white;
  padding: 30px;
  border-radius: 18px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
  overflow-y: auto;
  z-index: 1001;
}

.calendar-modal h2 {
  margin-top: 0;
  margin-bottom: 20px;
  text-align: center;
}

.calendar-clothing-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
  margin: 18px 0;
  max-height: 360px;
  overflow-y: auto;
}

.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.45);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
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

.outfit-picker-btn {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 10px;
  background: #eaeaea;
  color: #222;
  font-weight: bold;
  cursor: pointer;
  margin-bottom: 15px;
}

.outfit-picker-btn:hover {
  opacity: 0.85;
}

.outfit-picker {
  display: flex;
  flex-direction: column;
  gap: 10px;
  margin-bottom: 18px;
}

.outfit-picker-card {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  padding: 12px;
  background: #f4f4f4;
  border-radius: 12px;
}

.outfit-picker-card p {
  margin: 4px 0 0;
  color: #666;
  font-size: 14px;
}

.outfit-picker-card button {
  padding: 9px 13px;
  border: none;
  border-radius: 9px;
  background: #222;
  color: white;
  font-weight: bold;
  cursor: pointer;
}

.outfit-picker-card button:hover {
  opacity: 0.85;
}

.comment-label {
  display: flex;
  flex-direction: column;
  gap: 6px;
  font-weight: bold;
  margin-top: 14px;
}

.comment-label textarea {
  width: 100%;
  box-sizing: border-box;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 10px;
  font-family: inherit;
  resize: vertical;
}

.comment-indicator {
  position: absolute;
  bottom: 10px;
  right: 12px;
  font-size: 16px;
  color: #222;
}

.statistics-card {
  background: white;
  padding: 30px;
  border-radius: 18px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  margin-top: 25px;
}

.statistics-card h2 {
  margin-top: 0;
  text-align: center;
}

.statistics-main {
  font-size: 24px;
  font-weight: bold;
  text-align: center;
  color: #222;
  margin: 25px 0;
}

.statistics-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
}

.statistics-box {
  background: #f4f4f4;
  padding: 22px;
  border-radius: 16px;
  text-align: center;
}

.statistics-box h3 {
  margin: 0;
  font-size: 34px;
}

.statistics-box p {
  margin: 8px 0 0;
  color: #666;
}

@media (max-width: 700px) {
  .header {
    display: flex;
    padding: 24px;
    flex-direction: row;
    gap: 12px;
    align-items: center;
    justify-content: space-between;
  }
  .mobile-hide {
    display: none;
  }
  .logout-btn {
    align-self: center;
    margin-left: auto;
  }
  .content {
    margin: 20px auto;
  }
  .stats-grid, .statistics-grid {
    display: flex;
    flex-direction: row;
    gap: 8px;
    width: 100%;
  }
  .stat-card, .statistics-box {
    flex: 1;
    min-width: 0;
    padding: 10px 6px;
    text-align: center;
  }
  .stat-card h3, .statistics-box h3 {
    font-size: 18px;
  }
  .stat-card p, .statistics-box p {
    font-size: 12px;
  }
  .welcome-card h2{
    margin: 0;
  }
  .calendar-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(44px, 52px));
    justify-content: center;
    gap: 4px;
  }
  .calendar-header {
    gap: 6px;
    margin-bottom: 10px;
  }
  .calendar-header h2 {
    font-size: 17px;
    margin: 0;
  }
  .calendar-header button {
    width: 30px;
    height: 30px;
    padding: 0;
    font-size: 14px;
    border-radius: 50%;
  }
  .calendar-day {
    min-height: 38px;
    padding: 4px;
    border-radius: 8px;
    aspect-ratio: 1 / 1;
  }
  .day-number {
    font-size: 11px;
    top: 5px;
    left: 5px;
  }
  .plus {
    font-size: 16px;
  }
  .calendar-count {
    width: 16px;
    height: 16px;
    min-width: 16px;
    border-radius: 50%;
    font-size: 10px;
    bottom: 3px;
    left: 3px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .comment-indicator {
    font-size: 10px;
    bottom: 3px;
    right: 4px;
  }
  .statistics-main {
    margin: 0 0 25px 0;
  }
}
</style>