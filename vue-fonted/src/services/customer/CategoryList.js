import API from './APIService'

export const CategoryList = async () => {
  try {
    const resp = await API.get('products/categories')
    return resp.data
  } catch (error) {
    throw error
  }
}
