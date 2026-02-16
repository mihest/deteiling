<template>
    <section class="pt-30">
        <div class="h-[500px] p-4 flex items-center justify-center bg-[#141414] m-6 rounded-lg border-[#1F1F1F] border-2">
            <form @submit.prevent="handleLogin" class="text-white flex flex-col gap-6 w-[360px] max-w-full">
                <h1 class="text-3xl font-sans text-white mb-2">Вход в аккаунт</h1>
                <input 
                    v-model="login"
                    type="text" 
                    placeholder="Логин или Email" 
                    class="w-full bg-[#1F1F1F] border border-gray-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FC0320] focus:border-transparent transition"
                >
                <input 
                    v-model="password"
                    type="password" 
                    placeholder="Пароль" 
                    class="w-full bg-[#1F1F1F] border border-gray-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FC0320] focus:border-transparent transition"
                >
                <p v-if="error" class="text-sm text-red-400">{{ error }}</p>
                <button 
                    type="submit"
                    class="w-full bg-[#FC0320] hover:bg-red-600 text-white font-medium py-4 rounded-lg transition-colors"
                >
                    {{ loading ? 'Входим…' : 'Войти' }}
                </button>
                <p>Нет аккаунта? <a href="/register" class="text-gray-600 hover:text-blue-500 transition-colors duration-300">Зарегистрироваться</a></p>
            </form>
        </div>
    </section>
</template>

<script setup>
import { ref } from 'vue'

const login = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)

const getCsrf = () => {
  const meta = document.querySelector('meta[name="csrf-token"]')
  return meta?.getAttribute('content') || ''
}

const handleLogin = async () => {
  error.value = ''
  loading.value = true

  try {
    const csrf = getCsrf()
    if (!csrf) {
      throw new Error('Не найден CSRF-токен (meta csrf-token).')
    }

    const body = new URLSearchParams()
    body.set('login', login.value)
    body.set('password', password.value)

    const res = await fetch('/login', {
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
      error.value = data.errors?.[firstField]?.[0] || 'Ошибка входа'
    } else {
      error.value = 'Ошибка входа'
    }
  } catch (e) {
    error.value = e?.message || 'Ошибка входа'
  } finally {
    loading.value = false
  }
}
</script>