<template>
  <div class="dashboard">
    <div class="dashboard-header">
      <h1>Dashboard</h1>
      <button @click="handleLogout" class="logout-btn">Logout</button>
    </div>

    <div class="dashboard-content">
      <div v-if="user" class="user-info">
        <h2>Welcome, {{ user.name }}!</h2>
        <div class="user-details">
          <p><strong>Email:</strong> {{ user.email }}</p>
          <p><strong>User ID:</strong> {{ user.id }}</p>
          <p><strong>Member since:</strong> {{ formatDate(user.created_at) }}</p>
        </div>
      </div>

      <div class="info-card">
        <h3>🎉 You're authenticated!</h3>
        <p>This is a protected page that can only be accessed by authenticated users.</p>
        <p>Your JWT token is stored in an httpOnly cookie for security.</p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  middleware: 'auth',
})

const authStore = useAuthStore()
const { logout } = useAuth()

const user = computed(() => authStore.user)

const handleLogout = async () => {
  await logout()
}

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}
</script>

<style scoped>
.dashboard {
  min-height: 100vh;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 2rem;
}

.dashboard-header {
  max-width: 800px;
  margin: 0 auto 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  background: white;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.dashboard-header h1 {
  margin: 0;
  color: #333;
  font-size: 2rem;
}

.logout-btn {
  padding: 0.75rem 1.5rem;
  background-color: #e74c3c;
  color: white;
  border: none;
  border-radius: 4px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.3s;
}

.logout-btn:hover {
  background-color: #c0392b;
}

.dashboard-content {
  max-width: 800px;
  margin: 0 auto;
}

.user-info {
  background: white;
  padding: 2rem;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  margin-bottom: 2rem;
}

.user-info h2 {
  margin: 0 0 1.5rem;
  color: #333;
  font-size: 1.75rem;
}

.user-details {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.user-details p {
  margin: 0;
  color: #555;
  font-size: 1rem;
}

.user-details strong {
  color: #333;
}

.info-card {
  background: white;
  padding: 2rem;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.info-card h3 {
  margin: 0 0 1rem;
  color: #333;
  font-size: 1.5rem;
}

.info-card p {
  margin: 0.5rem 0;
  color: #666;
  line-height: 1.6;
}
</style>

