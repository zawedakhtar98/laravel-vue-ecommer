<template>
  <Navbar />
  <div class="container-fluid py-4">
    <div class="row g-2">
      <div class="col-lg-12 col-md-12">
        <div class="d-flex">
          <input
            type="text"
            name="search"
            @input="searchProduct(seachByProductName)"
            v-model="seachByProductName"
            placeholder="Search..."
            class="form-control w-100 py-3"
            autocomplete="off"
          />
        </div>
      </div>
      <div class="col-lg-3">
        <div class="card shadow">
          <div class="card-body">
            <aside class="filters">
              <h3>Filters</h3>

              <div>
                <h6>Category</h6>
                <label v-for="category in categories" :key="category.id">
                  <input
                    @change="getCategory(category.id, $event)"
                    :value="category.id"
                    type="checkbox"
                    :data-id="category.id"
                  />
                  {{ category.name }}
                </label>
              </div>

              <div>
                <h4>Price</h4>
                <input type="range" min="0" max="50000" />
              </div>
            </aside>
          </div>
        </div>
      </div>
      <div class="col-lg-9">
        <transition name="fade" mode="out-in">
          <div class="row g-4" v-if="loading" key="skeleton">
            <!-- Skeleton Loading Cards -->
            <div v-for="n in 8" :key="n" class="col-lg-3 col-md-6 col-sm-6">
              <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                <div class="skeleton skeleton-img rounded-3"></div>
                <div class="card-body px-0">
                  <div class="skeleton skeleton-line w-75 mb-3"></div>
                  <div class="skeleton skeleton-line w-50 mb-3"></div>
                  <div class="skeleton skeleton-btn w-100"></div>
                </div>
              </div>
            </div>
          </div>
          <div class="row g-4" v-else-if="products && products.length > 0">
            <!-- Product Cards -->
            <div v-for="product in products" :key="product.id" class="col-lg-3 col-md-6 col-sm-6">
              <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden product-card">
                <img :src="product.thum_img" class="card-img-top product-img" alt="product" />
                <div class="card-body d-flex flex-column">
                  <h6 class="fw-semibold">{{ product.name }} Id {{ product.id }}</h6>
                  <p class="text-muted mb-3">₹ {{ product.price }}</p>

                  <!-- <button v-if="alreadyAddCart(product.id)" class="btn btn-dark mt-auto rounded-pill">
                                        Already Added
                                    </button> -->
                  <span class="text-danger text-center" v-if="product.stock < 1"
                    >Out Off Stock</span
                  >
                  <button
                    class="btn btn-dark mt-auto rounded-pill"
                    v-else
                    @click="addToCart(product.id)"
                  >
                    Add to Cart
                  </button>
                </div>
              </div>
            </div>
          </div>
          <div v-else key="no-products" class="card-body shadow">
            <h6 class="text-center">No products found!</h6>
          </div>
        </transition>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue'
import Navbar from '../components/Navbar.vue'
import { ProductList } from '@/services/customer/ProductService'
import { getProductsByName } from '@/services/customer/ProductService'
import { getProductByCategory } from '@/services/customer/ProductService'
import { CategoryList } from '@/services/customer/CategoryList'
import { useAuthStore } from '@/customer/stores/auth'
import { useCartStore } from '@/customer/stores/cart'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const cart = useCartStore()
const router = useRouter()

const products = ref([])
const categories = ref([])
const selectedCategory = ref([])
const loading = ref(true)
const seachByProductName = ref('')
// For minimum skeleton display
let loadingTimeout = null

const getCategory = async (id, event) => {
  if (event.target.checked) {
    if (!selectedCategory.value.includes(id)) {
      selectedCategory.value.push(id)
    }
  } else {
    selectedCategory.value = selectedCategory.value.filter((item) => item !== id)
  }
  // if (loadingTimeout) clearTimeout(loadingTimeout);
  // const minDelay = new Promise(resolve => loadingTimeout = setTimeout(resolve, 500));
  try {
    loading.value = true
    const minDelay = new Promise((resolve) => setTimeout(resolve, 1000))
    const resp = await getProductByCategory(selectedCategory.value)
    console.log('search by category call')
    console.log(resp.data)
    products.value = resp.data
    await minDelay
  } catch (error) {
    throw error
  } finally {
    loading.value = false
  }
}

const fetchProductList = async () => {
  loading.value = true

  // Minimum delay to show skeleton
  const minDelay = new Promise((resolve) => setTimeout(resolve, 500))

  try {
    const resp = await ProductList()
    const result = resp.data
    await minDelay
    return result
  } catch (error) {
    throw error
  } finally {
    loading.value = false
  }
}

const debounce = (fn, delay) => {
  let timeoutId
  return (...args) => {
    if (timeoutId) clearTimeout(timeoutId)
    timeoutId = setTimeout(() => fn(...args), delay)
  }
}
const searchProduct = debounce(async (query) => {
  if (loadingTimeout) clearTimeout(loadingTimeout)
  if (query !== '') {
    loading.value = true
    try {
      const minDelay = new Promise((resolve) => (loadingTimeout = setTimeout(resolve, 500)))
      const resp = await getProductsByName(query)
      products.value = resp.data
      await minDelay
    } catch (error) {
      console.log(error)
    } finally {
      loading.value = false
    }
  } else {
    loading.value = true
    const minDelay = new Promise((resolve) => (loadingTimeout = setTimeout(resolve, 500)))
    products.value = await fetchProductList()
    await minDelay
    loading.value = false
  }
}, 300)

const addToCart = async (product_id) => {
  const form = new FormData()
  form.append('product_id', product_id)
  form.append('quantity', 1)
  // debugger
  const resp = await cart.addToCart(form)
  // debugger
  if (resp.status) {
    router.push('/cart')
  }
}
const filteredProducts = computed(() => {
  if (selectedCategory.value.length === 0) {
    return products.value
  }
  // if ()
  return products.value.filter((product) => selectedCategory.value.includes(product.category_id))
})

onMounted(async () => {
  if (auth.isLogin) {
    await cart.fetchCartItems()
  }

  products.value = await fetchProductList()
  const cat_resp = await CategoryList()
  categories.value = cat_resp.data
})

// const alreadyAddCart = (productId) => {
//     return cart.items.some((item) => item.product_id === productId);
// }
</script>

<style>
/* Fade transition for skeleton and product list */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.5s;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

/*  Search */
.top-search {
  display: flex;
  padding: 10px;
  background: #f5f5f5;
}

.top-search input {
  flex: 1;
  padding: 10px;
}

.top-search button {
  padding: 10px;
}

/* 🧭 Navbar */
.navbar {
  display: flex;
  justify-content: space-between;
  padding: 15px;
  background: #222;
  color: white;
}

.nav-icons span {
  margin-left: 15px;
  cursor: pointer;
}

/* 🎞️ Carousel */
.carousel img {
  width: 100%;
  height: 300px;
  object-fit: cover;
}

/* 📦 Layout */
.content {
  display: flex;
}

/* 📂 Filters */
.filters {
  width: 250px;
  padding: 20px;
  border-right: 1px solid #ddd;
}

.filters label {
  display: block;
}

/* 🛍️ Products */
.products {
  flex: 1;
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 20px;
  padding: 20px;
}

.product-card {
  border: 1px solid #eee;
  padding: 15px;
  text-align: center;
}

.product-card img {
  width: 100%;
}

.price {
  color: green;
  font-weight: bold;
}
</style>

<style>
/* .loader-box {
    text-align: center;
    margin-top: 50px;
}

.spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #ddd;
    border-top: 4px solid #42b983;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: auto;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

.product-card {
    border: 1px solid #ddd;
    padding: 12px;
    margin: 10px 0;
} 
height: 220px;
object-fit: cover;
}*/

.product-card {
  transition: 0.3s ease;
}

.product-card:hover {
  transform: translateY(-6px);
}

.skeleton {
  background: linear-gradient(90deg, #f0f0f0 25%, #e4e4e4 37%, #f0f0f0 63%);
  background-size: 400% 100%;
  animation: shimmer 1.4s infinite;
}

.skeleton-line {
  height: 14px;
  border-radius: 8px;
}

.skeleton-img {
  height: 150px;
  border-radius: 12px;
}

.skeleton-btn {
  height: 38px;
  border-radius: 50px;
}

@keyframes shimmer {
  0% {
    background-position: 100% 0;
  }

  100% {
    background-position: -100% 0;
  }
}
</style>
