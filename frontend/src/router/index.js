import { createRouter, createWebHistory } from 'vue-router'
import { useAuth } from '@/stores/auth'

import WelcomeView from '@/views/WelcomeView.vue'
import SuspendedView from '@/views/SuspendedView.vue'
import LoginView from '@/views/auth/LoginView.vue'
import RegisterView from '@/views/auth/RegisterView.vue'
import HomeView from '@/views/trainee/HomeView.vue'
import ExploreView from '@/views/trainee/ExploreView.vue'
import FavoritesView from '@/views/trainee/FavoritesView.vue'
import ReportsView from '@/views/trainee/ReportsView.vue'
import CoachesIndexView from '@/views/trainee/CoachesIndexView.vue'
import CoachesShowView from '@/views/trainee/CoachesShowView.vue'
import SallesIndexView from '@/views/trainee/SallesIndexView.vue'
import SallesShowView from '@/views/trainee/SallesShowView.vue'
import CommunitiesIndexView from '@/views/trainee/communities/CommunitiesIndexView.vue'
import CommunitiesShowView from '@/views/trainee/communities/CommunitiesShowView.vue'
import PostCreateView from '@/views/trainee/communities/PostCreateView.vue'
import PostEditView from '@/views/trainee/communities/PostEditView.vue'
import PostShowView from '@/views/trainee/communities/PostShowView.vue'
import ProfileShowView from '@/views/profile/ProfileShowView.vue'
import ProfileEditView from '@/views/profile/ProfileEditView.vue'
import CoachSallesIndexView from '@/views/coach/CoachSallesIndexView.vue'
import CoachSalleCreateView from '@/views/coach/CoachSalleCreateView.vue'
import CoachSalleEditView from '@/views/coach/CoachSalleEditView.vue'
import CoachOpinionsIndexView from '@/views/coach/CoachOpinionsIndexView.vue'
import CoachSpecialitiesIndexView from '@/views/coach/CoachSpecialitiesIndexView.vue'
import AdminDashboardView from '@/views/admin/AdminDashboardView.vue'
import AdminUsersView from '@/views/admin/AdminUsersView.vue'
import AdminManagementView from '@/views/admin/AdminManagementView.vue'
import AdminSportsView from '@/views/admin/AdminSportsView.vue'
import AdminServicesView from '@/views/admin/AdminServicesView.vue'
import AdminSpecialitiesView from '@/views/admin/AdminSpecialitiesView.vue'
import AdminEquipmentsView from '@/views/admin/AdminEquipmentsView.vue'
import AdminReportsView from '@/views/admin/AdminReportsView.vue'
import AdminVerificationsView from '@/views/admin/AdminVerificationsView.vue'
import AdminCommunitiesView from '@/views/admin/AdminCommunitiesView.vue'

const routes = [
  { path: '/', name: 'welcome', component: WelcomeView, meta: { guestOnly: true } },
  { path: '/suspended/:user', name: 'suspended.show', component: SuspendedView },
  { path: '/login', name: 'login', component: LoginView, meta: { guestOnly: true } },
  { path: '/register', name: 'register', component: RegisterView, meta: { guestOnly: true } },

  { path: '/home', name: 'home', component: HomeView, meta: { requiresAuth: true } },
  { path: '/explore', name: 'explore', component: ExploreView, meta: { requiresAuth: true } },
  { path: '/favorites', name: 'favorites.index', component: FavoritesView, meta: { requiresAuth: true } },
  { path: '/reports', name: 'reports.index', component: ReportsView, meta: { requiresAuth: true } },

  { path: '/coaches', name: 'coaches.index', component: CoachesIndexView, meta: { requiresAuth: true } },
  { path: '/coaches/:id', name: 'coaches.show', component: CoachesShowView, meta: { requiresAuth: true } },

  { path: '/salles', name: 'salles.index', component: SallesIndexView, meta: { requiresAuth: true } },
  { path: '/salles/:id', name: 'salles.show', component: SallesShowView, meta: { requiresAuth: true } },

  { path: '/communities', name: 'communities.index', component: CommunitiesIndexView, meta: { requiresAuth: true } },
  { path: '/communities/:id', name: 'communities.show', component: CommunitiesShowView, meta: { requiresAuth: true } },
  { path: '/posts/create', name: 'posts.create', component: PostCreateView, meta: { requiresAuth: true } },
  { path: '/posts/:id', name: 'posts.show', component: PostShowView, meta: { requiresAuth: true } },
  { path: '/posts/:id/edit', name: 'posts.edit', component: PostEditView, meta: { requiresAuth: true } },

  {
    path: '/profile',
    name: 'profile.index',
    meta: { requiresAuth: true },
    beforeEnter: () => {
      const { state } = useAuth()
      return state.user ? `/profile/${state.user.id}` : '/login'
    },
    component: ProfileShowView,
  },
  { path: '/profile/:id', name: 'profile.show', component: ProfileShowView, meta: { requiresAuth: true } },
  { path: '/profile/:id/edit', name: 'profile.edit', component: ProfileEditView, meta: { requiresAuth: true } },

  { path: '/coach/salles', name: 'coach.salles', component: CoachSallesIndexView, meta: { requiresAuth: true, requiresCoach: true } },
  { path: '/coach/salles/create', name: 'coach.salles.create', component: CoachSalleCreateView, meta: { requiresAuth: true, requiresCoach: true } },
  { path: '/coach/salles/:id/edit', name: 'coach.salles.edit', component: CoachSalleEditView, meta: { requiresAuth: true, requiresCoach: true } },
  { path: '/coach/opinions', name: 'coach.opinions', component: CoachOpinionsIndexView, meta: { requiresAuth: true, requiresCoach: true } },
  { path: '/specialities', name: 'coach.specialities.index', component: CoachSpecialitiesIndexView, meta: { requiresAuth: true, requiresCoach: true } },

  { path: '/admin/dashboard', name: 'admin.dashboard', component: AdminDashboardView, meta: { requiresAuth: true, requiresAdmin: true } },
  { path: '/admin/users', name: 'admin.users', component: AdminUsersView, meta: { requiresAuth: true, requiresAdmin: true } },
  { path: '/admin/management', name: 'admin.management', component: AdminManagementView, meta: { requiresAuth: true, requiresAdmin: true } },
  { path: '/admin/management/sports', name: 'management.sports.index', component: AdminSportsView, meta: { requiresAuth: true, requiresAdmin: true } },
  { path: '/admin/management/services', name: 'management.services.index', component: AdminServicesView, meta: { requiresAuth: true, requiresAdmin: true } },
  { path: '/admin/management/specialities', name: 'management.specialities.index', component: AdminSpecialitiesView, meta: { requiresAuth: true, requiresAdmin: true } },
  { path: '/admin/management/equipments', name: 'management.equipments.index', component: AdminEquipmentsView, meta: { requiresAuth: true, requiresAdmin: true } },
  { path: '/admin/reports', name: 'admin.reports', component: AdminReportsView, meta: { requiresAuth: true, requiresAdmin: true } },
  { path: '/admin/verifications', name: 'admin.verifications', component: AdminVerificationsView, meta: { requiresAuth: true, requiresAdmin: true } },
  { path: '/admin/communities', name: 'admin.communities', component: AdminCommunitiesView, meta: { requiresAuth: true, requiresAdmin: true } },

  { path: '/:pathMatch(.*)*', redirect: '/' },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior() {
    return { top: 0 }
  },
})

router.beforeEach(async (to) => {
  const { state, isAuthenticated, isAdmin, canAccessCoach, fetchMe } = useAuth()

  if (!state.initialized) {
    await fetchMe()
  }

  if (to.meta.guestOnly && isAuthenticated.value) {
    if (state.isSuspended && state.user) {
      return `/suspended/${state.user.id}`
    }
    return '/home'
  }

  if (to.meta.requiresAuth) {
    if (!isAuthenticated.value) {
      return '/login'
    }
    if (state.isSuspended && state.user) {
      return `/suspended/${state.user.id}`
    }
    if (to.meta.requiresAdmin && !isAdmin.value) {
      return '/home'
    }
    if (to.meta.requiresCoach && !canAccessCoach.value) {
      return '/home'
    }
  }

  return true
})

export default router
