<template>
    <section class="pt-30">
        <div class="h-[850px] p-4 flex items-center justify-center bg-[#141414] m-6 rounded-lg border-[#1F1F1F] border-2">
            <form @submit.prevent="handleRegister" class="text-white flex flex-col gap-4 w-[420px] max-w-full">
                <h1 class="text-3xl font-sans text-white mb-2">Регистрация</h1>
                
                <input 
                    v-model="lastName"
                    type="text" 
                    placeholder="Фамилия" 
                    class="w-full bg-[#1F1F1F] border border-gray-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FC0320] focus:border-transparent transition"
                >

                <input 
                    v-model="firstName"
                    type="text" 
                    placeholder="Имя" 
                    class="w-full bg-[#1F1F1F] border border-gray-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FC0320] focus:border-transparent transition"
                >

                <input 
                    v-model="patronymic"
                    type="text" 
                    placeholder="Отчество (необязательно)" 
                    class="w-full bg-[#1F1F1F] border border-gray-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FC0320] focus:border-transparent transition"
                >

                <input 
                    v-model="birthdayDate"
                    type="date" 
                    placeholder="Дата рождения" 
                    class="w-full bg-[#1F1F1F] border border-gray-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FC0320] focus:border-transparent transition"
                >
                
                <input 
                    v-model="email"
                    type="email" 
                    placeholder="Email" 
                    class="w-full bg-[#1F1F1F] border border-gray-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FC0320] focus:border-transparent transition"
                >

                <input 
                    v-model="tel"
                    type="tel" 
                    placeholder="Телефон" 
                    class="w-full bg-[#1F1F1F] border border-gray-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FC0320] focus:border-transparent transition"
                >

                <input 
                    v-model="login"
                    type="text" 
                    placeholder="Логин (если пусто — сгенерируем из email)" 
                    class="w-full bg-[#1F1F1F] border border-gray-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FC0320] focus:border-transparent transition"
                >
                
                <input 
                    v-model="password"
                    type="password" 
                    placeholder="Пароль" 
                    class="w-full bg-[#1F1F1F] border border-gray-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FC0320] focus:border-transparent transition"
                >
                
                <input 
                    v-model="confirmPassword"
                    type="password" 
                    placeholder="Подтверждение пароля" 
                    class="w-full bg-[#1F1F1F] border border-gray-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FC0320] focus:border-transparent transition"
                >

                <p v-if="error" class="text-sm text-red-400">{{ error }}</p>
                
                <button 
                    type="submit"
                    class="w-full bg-[#FC0320] hover:bg-red-600 text-white font-medium py-4 rounded-lg transition-colors"
                >
                    {{ loading ? 'Регистрируем…' : 'Зарегистрироваться' }}
                </button>
                
                <p>Уже есть аккаунт? <a href="/login" class="text-gray-600 hover:text-blue-500 transition-colors duration-300">Войти</a></p>
            </form>
        </div>
    </section>
</template>

<script setup>
import { ref } from 'vue'

const lastName = ref('')
const firstName = ref('')
const patronymic = ref('')
const birthdayDate = ref('')
const email = ref('')
const tel = ref('')
const login = ref('')
const password = ref('')
const confirmPassword = ref('')
const error = ref('')
const loading = ref(false)

const getCsrf = () => {
  const meta = document.querySelector('meta[name="csrf-token"]')
  return meta?.getAttribute('content') || ''
}

const handleRegister = async () => {
  error.value = ''
  loading.value = true

  try {
    const csrf = getCsrf()
    if (!csrf) throw new Error('Не найден CSRF-токен (meta csrf-token).')

    const body = new URLSearchParams()
    body.set('last_name', lastName.value)
    body.set('first_name', firstName.value)
    body.set('patronymic', patronymic.value)
    body.set('birthday_date', birthdayDate.value)
    body.set('email', email.value)
    body.set('tel', tel.value)
    body.set('login', login.value)
    body.set('password', password.value)
    body.set('password_confirmation', confirmPassword.value)

    const res = await fetch('/register', {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
        'X-CSRF-TOKEN': csrf,
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
      },
      body: body.toString(),
    })

    if (res.ok) {
      window.location.href = '/profile'
      return
    }

    let data = null
    try { data = await res.json() } catch (_) {}

    if (data?.message) {
      error.value = data.message
    } else if (data?.errors) {
      const firstField = Object.keys(data.errors)[0]
      error.value = data.errors?.[firstField]?.[0] || 'Ошибка регистрации'
    } else {
      error.value = 'Ошибка регистрации'
    }
  } catch (e) {
    error.value = e?.message || 'Ошибка регистрации'
  } finally {
    loading.value = false
  }
}
</script>