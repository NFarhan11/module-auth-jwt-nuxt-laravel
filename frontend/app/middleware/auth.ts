export default defineNuxtRouteMiddleware(async (to, from) => {
  const authStore = useAuthStore();
  const { fetchUser } = useAuth();

  // If user is not authenticated, try to fetch user data
  if (!authStore.isAuthenticated) {
    const user = await fetchUser();

    if (!user) {
      // Redirect to login if user is not authenticated
      return navigateTo("/login");
    }
  }
});
