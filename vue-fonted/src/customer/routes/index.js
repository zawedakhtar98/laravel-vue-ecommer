import Home from '../pages/Home.vue'
import CartPage from '../pages/CartPage.vue'
import RegisterPage from '../pages/RegisterPage.vue'
import LoginPage from '../pages/LoginPage.vue'
import ShippingDetailsPage from '../pages/ShippingDetailsPage.vue'
import PaymentPage from '../pages/PaymentPage.vue'

const customerRoutes = [
  {
    path: '/',
    component: Home,
  },
  {
    path: '/register',
    component: RegisterPage,
    meta: { guestOnly: true },
  },
  {
    path: '/login',
    name: 'login',
    component: LoginPage,
    meta: { guestOnly: true },
  },
  {
    path: '/cart',
    component: CartPage,

    meta: { requiresAuth: true, guestOnly: false },
  },
  {
    path: '/shipping',
    component: ShippingDetailsPage,
    meta: { requiresAuth: true },
  },
  {
    path: '/payment',
    component: PaymentPage,
    meta: { requiresAuth: true },
  },
]

export default customerRoutes
