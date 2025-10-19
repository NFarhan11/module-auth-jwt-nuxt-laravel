import { defineStore } from "pinia";

interface User {
  id: number;
  name: string;
  email: string;
  email_verified_at: string | null;
  created_at: string;
  updated_at: string;
}

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: null as User | null,
    isAuthenticated: false,
  }),

  actions: {
    setUser(user: User | null) {
      this.user = user;
      this.isAuthenticated = !!user;
    },

    clearUser() {
      this.user = null;
      this.isAuthenticated = false;
    },
  },

  getters: {
    getUser: (state) => state.user,
    checkAuth: (state) => state.isAuthenticated,
  },
});
