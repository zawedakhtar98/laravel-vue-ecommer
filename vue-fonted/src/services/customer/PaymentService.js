import API from './APIService'

const makePayment = async (payload) => {
  try {
    const resp = await API.post('payment', payload)
    return resp
  } catch (err) {
    return err
  }
}

const verifyPayment = async (payload) => {
  return API.post('/payment/verify', payload).catch((e) => e)
}
export { makePayment, verifyPayment }
