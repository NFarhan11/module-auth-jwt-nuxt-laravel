import { useAuthStore } from "~/stores/auth";

interface RegisterData {
  name: string;
  email: string;
  password: string;
  password_confirmation: string;
}

interface LoginData {
  email: string;
  password: string;
}

export const useAuth = () => {
  const authStore = useAuthStore();
  const config = useRuntimeConfig();
  const router = useRouter();

  const register = async (data: RegisterData) => {
    try {
      const response = await $fetch<{
        success: boolean;
        message: string;
        user: any;
      }>(`${config.public.apiBase}/api/auth/register`, {
        method: "POST",
        body: data,
        credentials: "include",
      });

      if (response.success) {
        authStore.setUser(response.user);
        return { success: true, message: response.message };
      }

      return { success: false, message: "Registration failed" };
    } catch (error: any) {
      const message = error.data?.message || "Registration failed";
      return { success: false, message, errors: error.data?.errors };
    }
  };

  const login = async (data: LoginData) => {
    try {
      const response = await $fetch<{ success: boolean; message: string }>(
        `${config.public.apiBase}/api/auth/login`,
        {
          method: "POST",
          body: data,
          credentials: "include",
        }
      );

      if (response.success) {
        await fetchUser();
        return { success: true, message: response.message };
      }

      return { success: false, message: "Login failed" };
    } catch (error: any) {
      const message = error.data?.message || "Login failed";
      return { success: false, message, errors: error.data?.errors };
    }
  };

  const logout = async () => {
    try {
      await $fetch(`${config.public.apiBase}/api/auth/logout`, {
        method: "POST",
        credentials: "include",
      });

      authStore.clearUser();
      router.push("/login");
    } catch (error) {
      console.error("Logout failed:", error);
    }
  };

  const fetchUser = async () => {
    try {
      const response = await $fetch<{ success: boolean; user: any }>(
        `${config.public.apiBase}/api/auth/me`,
        {
          method: "GET",
          credentials: "include",
        }
      );

      if (response.success && response.user) {
        authStore.setUser(response.user);
        return response.user;
      }

      authStore.clearUser();
      return null;
    } catch (error) {
      authStore.clearUser();
      return null;
    }
  };

  const refreshToken = async () => {
    try {
      const response = await $fetch<{ success: boolean; message: string }>(
        `${config.public.apiBase}/api/auth/refresh`,
        {
          method: "POST",
          credentials: "include",
        }
      );

      if (response.success) {
        await fetchUser();
        return true;
      }

      return false;
    } catch (error) {
      console.error("Token refresh failed:", error);
      return false;
    }
  };

  return {
    register,
    login,
    logout,
    fetchUser,
    refreshToken,
  };
};
