import axios from 'axios'

const api = axios.create({
  baseURL: 'http://localhost:8080',
  withCredentials: true, // cookies enabled
  withXSRFToken: true,
})

export default api
