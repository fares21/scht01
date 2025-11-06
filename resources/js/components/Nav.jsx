import React from 'react'
import { Link, useLocation, useNavigate } from 'react-router-dom'

export default function Nav() {
  const { pathname } = useLocation()
  const navigate = useNavigate()
  const logout = () => {
    localStorage.removeItem('token')
    navigate('/')
  }

  const linkCls = (to) =>
    `px-3 py-1 rounded ${pathname === to ? 'bg-blue-600 text-white' : 'text-blue-700 hover:bg-blue-50'}`

  return (
    <nav className="bg-white border-b sticky top-0 z-10">
      <div className="max-w-6xl mx-auto p-3 flex items-center gap-3">
        <div className="font-semibold text-gray-800">لوحة المدرسة الذكية</div>
        <div className="flex gap-2 ms-4">
          <Link to="/panel" className={linkCls('/panel')}>الرئيسية</Link>
          <Link to="/panel/notifications" className={linkCls('/panel/notifications')}>الإشعارات</Link>
        </div>
        <div className="ms-auto">
          <button onClick={logout} className="px-3 py-1 rounded bg-red-600 text-white">خروج</button>
        </div>
      </div>
    </nav>
  )
}
