import React from 'react'

export default function Dashboard() {
  const [schedule, setSchedule] = React.useState([])
  const [grades, setGrades] = React.useState([])
  const [status, setStatus] = React.useState('')

  React.useEffect(() => {
    const token = localStorage.getItem('token') || ''
    ;(async () => {
      try {
        setStatus('جلب البيانات...')
        const [schRes, grdRes] = await Promise.all([
          fetch('/api/classes/1/schedule', { headers: { Authorization: `Bearer ${token}` } }),
          fetch('/api/students/1/grades', { headers: { Authorization: `Bearer ${token}` } })
        ])
        const sch = schRes.ok ? await schRes.json() : { items: [] }
        const grd = grdRes.ok ? await grdRes.json() : { grades: [] }
        setSchedule(sch.items || [])
        setGrades(grd.grades || [])
        setStatus('')
      } catch (e) {
        setStatus('تعذر تحميل البيانات')
      }
    })()
  }, [])

  return (
    <div className="space-y-8">
      <h2 className="text-lg font-semibold">لوحة التحكم</h2>

      {status && <div className="p-3 bg-yellow-50 border text-yellow-800 rounded">{status}</div>}

      <section>
        <h3 className="font-semibold mb-2">جدول الصف 1AS-A</h3>
        <div className="overflow-x-auto">
          <table className="min-w-full bg-white rounded shadow">
            <thead>
              <tr className="bg-gray-100 text-right">
                <th className="p-2">اليوم</th>
                <th className="p-2">المادة</th>
                <th className="p-2">الأستاذ</th>
                <th className="p-2">الوقت</th>
              </tr>
            </thead>
            <tbody>
              {(schedule || []).map((x, i) => (
                <tr key={i} className="border-t">
                  <td className="p-2">اليوم {x.day}</td>
                  <td className="p-2">{x.subject}</td>
                  <td className="p-2">{x.teacher}</td>
                  <td className="p-2">{x.start} - {x.end}</td>
                </tr>
              ))}
              {(!schedule || schedule.length === 0) && (
                <tr><td className="p-3 text-center text-gray-500" colSpan="4">لا يوجد بيانات</td></tr>
              )}
            </tbody>
          </table>
        </div>
      </section>

      <section>
        <h3 className="font-semibold mb-2">نتائج طالب (ID=1)</h3>
        <div className="overflow-x-auto">
          <table className="min-w-full bg-white rounded shadow">
            <thead>
              <tr className="bg-gray-100 text-right">
                <th className="p-2">الاختبار</th>
                <th className="p-2">المادة</th>
                <th className="p-2">العلامة</th>
                <th className="p-2">تاريخ النشر</th>
              </tr>
            </thead>
            <tbody>
              {(grades || []).map((g, i) => (
                <tr key={i} className="border-t">
                  <td className="p-2">{g.exam_name}</td>
                  <td className="p-2">{g.subject}</td>
                  <td className="p-2">{g.score}/{g.max_score}</td>
                  <td className="p-2">{g.published_at || '-'}</td>
                </tr>
              ))}
              {(!grades || grades.length === 0) && (
                <tr><td className="p-3 text-center text-gray-500" colSpan="4">لا يوجد نتائج</td></tr>
              )}
            </tbody>
          </table>
        </div>
      </section>
    </div>
  )
}
