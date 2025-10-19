<template>
  <div class="login-form">
    <h2>Login</h2>
    <form @submit.prevent="handleLogin">
      <div class="form-group">
        <label for="email">Email</label>
        <input
          id="email"
          v-model="formData.email"
          type="email"
          required
          placeholder="Enter your email"
        />
        <span v-if="errors.email" class="error">{{ errors.email[0] }}</span>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input
          id="password"
          v-model="formData.password"
          type="password"
          required
          placeholder="Enter your password"
        />
        <span v-if="errors.password" class="error">{{ errors.password[0] }}</span>
      </div>

      <div v-if="errorMessage" class="error-message">
        {{ errorMessage }}
      </div>

      <button type="submit" :disabled="loading">
        {{ loading ? 'Logging in...' : 'Login' }}
      </button>
    </form>

    <p class="redirect-link">
      Don't have an account? <NuxtLink to="/register">Register here</NuxtLink>
    </p>
  </div>
</template>

<script setup lang="ts">
const { login } = useAuth()
const router = useRouter()

const formData = ref({
  email: '',
  password: '',
})

const errors = ref<Record<string, string[]>>({})
const errorMessage = ref('')
const loading = ref(false)

const handleLogin = async () => {
  loading.value = true
  errors.value = {}
  errorMessage.value = ''

  const result = await login(formData.value)

  if (result.success) {
    router.push('/dashboard')
  } else {
    errorMessage.value = result.message
    if (result.errors) {
      errors.value = result.errors
    }
  }

  loading.value = false
}
</script>

<style scoped>
.login-form {
  max-width: 400px;
  margin: 2rem auto;
  padding: 2rem;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

h2 {
  margin-bottom: 1.5rem;
  color: #333;
  text-align: center;
}

.form-group {
  margin-bottom: 1.25rem;
}

label {
  display: block;
  margin-bottom: 0.5rem;
  color: #555;
  font-weight: 500;
}

input {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 1rem;
  transition: border-color 0.3s;
}

input:focus {
  outline: none;
  border-color: #4a90e2;
}

button {
  width: 100%;
  padding: 0.875rem;
  background-color: #4a90e2;
  color: white;
  border: none;
  border-radius: 4px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.3s;
}

button:hover:not(:disabled) {
  background-color: #357abd;
}

button:disabled {
  background-color: #a0c4e8;
  cursor: not-allowed;
}

.error {
  display: block;
  margin-top: 0.25rem;
  color: #e74c3c;
  font-size: 0.875rem;
}

.error-message {
  margin-bottom: 1rem;
  padding: 0.75rem;
  background-color: #fee;
  color: #e74c3c;
  border-radius: 4px;
  font-size: 0.875rem;
}

.redirect-link {
  margin-top: 1.5rem;
  text-align: center;
  color: #666;
}

.redirect-link a {
  color: #4a90e2;
  text-decoration: none;
  font-weight: 500;
}

.redirect-link a:hover {
  text-decoration: underline;
}
</style>

