import API from './APIService'

const ProductList = async () => {
  try {
    const resp = await API.get('products')
    return resp.data
  } catch (error) {
    throw error
  }
}

const getProductsByName = async (name) => {
  try {
    const resp = await API.get('products/search', {
      params: {
        product_name: name,
      },
    })
    return resp.data
  } catch (error) {
    throw error
  }
}

const getProductByCategory = async (category_id) => {
  try {
    const resp = await API.get('products/search', {
      params: {
        category_id: category_id,
      },
    })
    return resp.data
  } catch (error) {
    throw error
  }
}
export { ProductList, getProductsByName, getProductByCategory }
