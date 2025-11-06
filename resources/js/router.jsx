import React from 'react'
import { createBrowserRouter, redirect } from 'react-router-dom'
import App from './App'
import Login from './pages/Login'
import Dashboard from './pages/Dashboard'
import Notifications from './pages/Notifications'

const requireAuth = () => {
  const token = localStorage.getItem('token')
  if (!token) return redirect('/')
  return null
}

const router = createBrowserRouter([
  { path: '/', element: <Login /> },
  {
    path: '/panel',
    element: <App />,
    loader: requireAuth,
    children: [
      { index: true, element: <Dashboard /> },
      { path: 'notifications', element: <Notifications /> }
    ]
  }
])

export default router
