import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import Login from '../pages/Login.vue'
import Home from '../pages/Home.vue'
import Post from '../pages/Post.vue'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: Home
  },
  {
      path: '/posts/:slug',
      name: 'Post',
      component: Post
  },
  {
    path: '/login',
    name: 'Login',
    component: Login,
    meta: { guest: true }
  },
  // Admin Routes with Layout
  {
    path: '/admin',
    component: () => import('../layouts/AdminLayout.vue'),
    meta: { requiresAuth: true },
    children: [
        {
            path: '',
            redirect: 'dashboard'
        },
        {
            path: 'dashboard', 
            name: 'Dashboard',
            component: () => import('../pages/Admin/Dashboard.vue')
        },
        {
            path: 'posts', // /admin/posts
            name: 'AdminPostList',
            component: () => import('../pages/Admin/PostList.vue')
        },
        {
            path: 'posts/create',
            name: 'AdminPostCreate',
            component: () => import('../pages/Admin/PostEditor.vue')
        },
        {
            path: 'posts/:id/edit',
            name: 'AdminPostEdit',
            component: () => import('../pages/Admin/PostEditor.vue')
        },
        {
            path: 'categories',
            name: 'AdminCategoryList',
            component: () => import('../pages/Admin/CategoryList.vue')
        },
        {
            path: 'categories/create',
            name: 'AdminCategoryCreate',
            component: () => import('../pages/Admin/CategoryEditor.vue')
        },
        {
            path: 'categories/:id/edit',
            name: 'AdminCategoryEdit',
            component: () => import('../pages/Admin/CategoryEditor.vue')
        },
        {
            path: 'tags',
            name: 'AdminTagList',
            component: () => import('../pages/Admin/TagList.vue')
        },
        {
            path: 'tags/create',
            name: 'AdminTagCreate',
            component: () => import('../pages/Admin/TagEditor.vue')
        },
        {
            path: 'tags/:id/edit',
            name: 'AdminTagEdit',
            component: () => import('../pages/Admin/TagEditor.vue')
        },
        {
            path: 'users',
            name: 'AdminUserList',
            component: () => import('../pages/Admin/UserList.vue')
        },
        {
            path: 'users/create',
            name: 'AdminUserCreate',
            component: () => import('../pages/Admin/UserEditor.vue')
        },
        {
            path: 'users/:id/edit',
            name: 'AdminUserEdit',
            component: () => import('../pages/Admin/UserEditor.vue')
        },
        {
            path: 'media',
            name: 'AdminMediaLibrary',
            component: () => import('../pages/Admin/MediaLibrary.vue')
        },
        {
            path: 'comments',
            name: 'AdminCommentModeration',
            component: () => import('../pages/Admin/CommentModeration.vue')
        }
    ]
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore()
  
  // Try to fetch user if not authenticated
  if (!authStore.authenticated && !authStore.user) {
    await authStore.fetchUser()
  }

  if (to.meta.requiresAuth && !authStore.authenticated) {
    next('/login')
  } else if (to.meta.guest && authStore.authenticated) {
    next('/admin/dashboard')
  } else if (authStore.user?.role === 'viewer' && 
    (to.path.startsWith('/admin/users') || 
     to.path.startsWith('/admin/posts') || 
     to.path.startsWith('/admin/categories') || 
     to.path.startsWith('/admin/tags') || 
     to.path.startsWith('/admin/media'))) {
    // Restrict viewers to only Dashboard and Comments
    next('/admin/dashboard')
  } else if (authStore.user?.role === 'editor' && to.path.startsWith('/admin/users')) {
      // Editors cannot access users
      next('/admin/dashboard')
  } else {
    next()
  }
})

export default router
