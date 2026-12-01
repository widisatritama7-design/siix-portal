import React, { useMemo, useRef, useState } from 'react'
import RichTextEditor from '../DailyReportUtility/RichTextEditor.jsx'
import { createPortal } from 'react-dom'

export default function ProjectList({ wire, mingleData }) {
    const [rows, setRows]             = useState(mingleData?.rows ?? [])
    const [pagination, setPagination] = useState(mingleData?.pagination ?? {
        current_page: 1, last_page: 1, per_page: 10, total: 0, from: 0, to: 0,
    })

    const permissions = mingleData?.permissions ?? {
        canCreate: false, canEdit: false, canDelete: false,
    }
    const options = mingleData?.options ?? {
        statuses: ['Open', 'Closed'],
    }

    const [loadingPage, setLoadingPage]   = useState(false)
    const [saving, setSaving]             = useState(false)
    const [deletingId, setDeletingId]     = useState(null)
    const [toast, setToast]               = useState(null)
    const [hoverTooltip, setHoverTooltip] = useState(null)

    // Filters
    const [filterDateFrom, setFilterDateFrom] = useState('')
    const [filterDateTo, setFilterDateTo]     = useState('')
    const [filterStatus, setFilterStatus]     = useState('')
    const [filterOverdue, setFilterOverdue]   = useState(false)
    const [filterOverdueThisWeek, setFilterOverdueThisWeek] = useState(false)

    const isFilterActive = filterDateFrom || filterDateTo || filterStatus || filterOverdue || filterOverdueThisWeek

    // Update Status modal
    const [showStatusModal, setShowStatusModal] = useState(false)
    const [statusTarget, setStatusTarget]       = useState(null)
    const [statusValue, setStatusValue]         = useState('Closed')
    const [updatingStatus, setUpdatingStatus]   = useState(false)

    // Custom date picker modal
    const [showDatePicker, setShowDatePicker] = useState(false)
    const [calendarMonth, setCalendarMonth] = useState(() => {
        const d = new Date()
        return new Date(d.getFullYear(), d.getMonth(), 1)
    })

    // ===== HTML -> TEXT HELPERS =====
    const htmlToTextWithMarkers = (html) => {
        if (!html) return ''
        if (typeof window === 'undefined' || typeof document === 'undefined') return ''
        const container = document.createElement('div')
        container.innerHTML = html
        const walk = (node, depth = 0) => {
            let out = ''
            node.childNodes.forEach((child) => {
                if (child.nodeType === Node.TEXT_NODE) {
                    out += child.textContent
                } else if (child.nodeType === Node.ELEMENT_NODE) {
                    const tag = child.tagName.toLowerCase()
                    if (tag === 'ul' || tag === 'ol') {
                        const items = Array.from(child.children).filter(li => li.tagName.toLowerCase() === 'li')
                        items.forEach((li, i) => {
                            const marker = tag === 'ol' ? `${i + 1}. ` : '• '
                            out += '\n' + '  '.repeat(depth) + marker + walk(li, depth + 1).trim() + '\n'
                        })
                    } else if (tag === 'li') {
                        out += walk(child, depth)
                    } else if (tag === 'br') {
                        out += '\n'
                    } else if (tag === 'p' || tag === 'div') {
                        out += walk(child, depth) + '\n'
                    } else {
                        out += walk(child, depth)
                    }
                }
            })
            return out
        }
        return walk(container).replace(/\n{3,}/g, '\n\n').trim()
    }

    // ===== DATE PICKER HELPERS =====
    const getToday = () => {
        const d = new Date()
        d.setHours(0, 0, 0, 0)
        return d
    }

    const toIsoDate = (d) => {
        const y = d.getFullYear()
        const m = String(d.getMonth() + 1).padStart(2, '0')
        const day = String(d.getDate()).padStart(2, '0')
        return `${y}-${m}-${day}`
    }

    const formatDisplayDate = (iso) => {
        if (!iso) return ''
        const d = new Date(iso + 'T00:00:00')
        if (isNaN(d.getTime())) return ''
        return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' })
    }

    const isDateDisabled = (date) => {
        const today = getToday()
        const cmp = new Date(date)
        cmp.setHours(0, 0, 0, 0)
        return cmp < today // sebelum hari ini → disabled
    }

    const openDatePicker = () => {
        if (form.due_date) {
            const d = new Date(form.due_date + 'T00:00:00')
            setCalendarMonth(new Date(d.getFullYear(), d.getMonth(), 1))
        } else {
            const now = new Date()
            setCalendarMonth(new Date(now.getFullYear(), now.getMonth(), 1))
        }
        setShowDatePicker(true)
    }

    const selectDate = (date) => {
        if (isDateDisabled(date)) return
        setForm(prev => ({ ...prev, due_date: toIsoDate(date) }))
        setShowDatePicker(false)
    }

    const clearDate = () => {
        setForm(prev => ({ ...prev, due_date: '' }))
        setShowDatePicker(false)
    }

    const gotoToday = () => {
        const now = getToday()
        setForm(prev => ({ ...prev, due_date: toIsoDate(now) }))
        setCalendarMonth(new Date(now.getFullYear(), now.getMonth(), 1))
        setShowDatePicker(false)
    }

    const prevMonth = () => {
        setCalendarMonth(prev => new Date(prev.getFullYear(), prev.getMonth() - 1, 1))
    }

    const nextMonth = () => {
        setCalendarMonth(prev => new Date(prev.getFullYear(), prev.getMonth() + 1, 1))
    }

    const buildCalendarDays = () => {
        const year = calendarMonth.getFullYear()
        const month = calendarMonth.getMonth()
        const firstDay = new Date(year, month, 1)
        let startOffset = firstDay.getDay()
        const daysInMonth = new Date(year, month + 1, 0).getDate()
        const days = []

        for (let i = startOffset; i > 0; i--) {
            const d = new Date(year, month, 1 - i)
            days.push({ date: d, inMonth: false })
        }
        for (let i = 1; i <= daysInMonth; i++) {
            days.push({ date: new Date(year, month, i), inMonth: true })
        }
        while (days.length < 42) {
            const last = days[days.length - 1].date
            const next = new Date(last.getFullYear(), last.getMonth(), last.getDate() + 1)
            days.push({ date: next, inMonth: false })
        }
        return days
    }

    // ===== UPDATE STATUS =====
    const openStatusModal = (row) => {
        setStatusTarget(row)
        setStatusValue(row.status)
        setShowStatusModal(true)
    }

    const confirmUpdateStatus = async () => {
        if (!statusTarget) return
        setUpdatingStatus(true)
        try {
            const result = await wire.updateStatus(statusTarget.id, statusValue)
            if (result.success) {
                setRows(result.data.rows)
                setPagination(result.data.pagination)
                showToast(result.message, 'success')
                setShowStatusModal(false)
                setStatusTarget(null)
            } else {
                showToast(result.message, 'error')
            }
        } catch (e) {
            showToast('Failed to update status: ' + e.message, 'error')
        } finally {
            setUpdatingStatus(false)
        }
    }

    const hasLongContent = (html) => {
        const text = htmlToTextWithMarkers(html)
        if (!text) return false
        const wordCount = text.replace(/\s+/g, ' ').trim().split(' ').length
        const lineCount = text.split('\n').filter(l => l.trim() !== '').length
        return wordCount > 30 || lineCount > 3
    }

    const renderPreview = (html, maxWords = 30, maxLines = 3) => {
        const text = htmlToTextWithMarkers(html)
        if (!text) return '-'
        let lines = text.split('\n')
        if (lines.length > maxLines) return lines.slice(0, maxLines).join('\n') + '\n...'
        const words = text.replace(/\s+/g, ' ').trim().split(' ')
        if (words.length > maxWords) return words.slice(0, maxWords).join(' ') + '...'
        return text
    }

    // ===== FORM STATE =====
    const [showModal, setShowModal] = useState(false)
    const emptyForm = {
        id: null,
        desc: '',
        remarks: '',
        status: 'Open',
        due_date: '',
    }
    const [form, setForm] = useState(emptyForm)

    // Delete modal
    const [showDeleteModal, setShowDeleteModal] = useState(false)
    const [deleteTarget, setDeleteTarget]       = useState(null)

    const showToast = (message, type = 'success') => {
        setToast({ message, type })
        setTimeout(() => setToast(null), 3500)
    }

    // ===== PAGINATION =====
    const gotoPage = async (page) => {
        if (page < 1 || page > pagination.last_page || page === pagination.current_page) return
        setLoadingPage(true)
        try {
            const result = await wire.gotoPage(page)
            setRows(result.rows)
            setPagination(result.pagination)
        } catch (e) {
            showToast('Failed to change page: ' + e.message, 'error')
        } finally {
            setLoadingPage(false)
        }
    }

    // ===== OPEN MODAL =====
    const openCreate = () => {
        if (!permissions.canCreate) return
        setForm({ ...emptyForm })
        setShowModal(true)
    }

    const openEdit = (row) => {
        if (!permissions.canEdit) return
        setForm({
            id: row.id,
            desc: row.desc ?? '',
            remarks: row.remarks ?? '',
            status: row.status ?? 'Open',
            due_date: row.due_date ?? '',
        })
        setShowModal(true)
    }

    // ===== SAVE =====
    const handleSave = async (e) => {
        e.preventDefault()
        setSaving(true)
        try {
            const payload = {
                id: form.id,
                desc: form.desc,
                remarks: form.remarks,
                status: form.status,
                due_date: form.due_date,
            }
            const result = await wire.save(payload)
            if (result.success) {
                setRows(result.data.rows)
                setPagination(result.data.pagination)
                showToast(result.message, 'success')
                setShowModal(false)
            } else {
                showToast(result.message, 'error')
            }
        } catch (e) {
            showToast('Failed to save: ' + e.message, 'error')
        } finally {
            setSaving(false)
        }
    }

    // ===== DELETE =====
    const openDeleteConfirm = (row) => {
        if (!permissions.canDelete) return
        if (row.status !== 'Open') return
        setDeleteTarget(row)
        setShowDeleteModal(true)
    }

    const confirmDelete = async () => {
        if (!deleteTarget) return
        setDeletingId(deleteTarget.id)
        try {
            const result = await wire.deleteRow(deleteTarget.id)
            if (result.success) {
                setRows(result.data.rows)
                setPagination(result.data.pagination)
                showToast(result.message, 'success')
                setShowDeleteModal(false)
                setDeleteTarget(null)
            } else {
                showToast(result.message, 'error')
            }
        } catch (e) {
            showToast('Failed to delete: ' + e.message, 'error')
        } finally {
            setDeletingId(null)
        }
    }

    const filtered = useMemo(() => {
        const todayIso = toIsoDate(getToday())
        return rows.filter(r => {
            if (filterStatus && r.status !== filterStatus) return false

            // Overdue (semua waktu)
            if (filterOverdue) {
                if (r.status !== 'Open') return false
                if (!r.due_date) return false
                if (r.due_date >= todayIso) return false
            }

            // Overdue this week (Minggu - Sabtu)
            if (filterOverdueThisWeek) {
                if (r.status !== 'Open') return false
                if (!r.due_date) return false
                if (r.due_date >= todayIso) return false
                const start = toIsoDate(new Date(getToday().getFullYear(), getToday().getMonth(), getToday().getDate() - getToday().getDay()))
                const end   = toIsoDate(new Date(getToday().getFullYear(), getToday().getMonth(), getToday().getDate() - getToday().getDay() + 6))
                if (r.due_date < start || r.due_date > end) return false
            }

            if (filterDateFrom || filterDateTo) {
                const parts = (r.created_at || '').split(' ')[0].split('/')
                if (parts.length === 3) {
                    const iso = `${parts[2]}-${parts[1]}-${parts[0]}`
                    if (filterDateFrom && iso < filterDateFrom) return false
                    if (filterDateTo && iso > filterDateTo) return false
                }
            }
            return true
        })
    }, [rows, filterStatus, filterOverdue, filterOverdueThisWeek, filterDateFrom, filterDateTo])

    const resetFilters = () => {
        setFilterDateFrom('')
        setFilterDateTo('')
        setFilterStatus('')
        setFilterOverdue(false)
        setFilterOverdueThisWeek(false)
    }

    // ===== COLORS =====
    const statusColor = (s) => {
        switch (s) {
            case 'Open': return 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300'
            case 'Closed': return 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300'
            default: return 'bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300'
        }
    }
    const dueDateColor = (dueDate) => {
        if (!dueDate) return ''
        const today = getToday()
        const due = new Date(dueDate + 'T00:00:00')
        const diff = Math.ceil((due - today) / (1000 * 60 * 60 * 24))
        if (diff < 0) return 'text-red-600 dark:text-red-400 font-bold'
        if (diff <= 3) return 'text-amber-600 dark:text-amber-400 font-semibold'
        return 'text-zinc-600 dark:text-zinc-400'
    }

    const getPageNumbers = () => {
        const { current_page, last_page } = pagination
        const pages = []
        if (last_page <= 5) {
            for (let i = 1; i <= last_page; i++) pages.push(i)
        } else {
            pages.push(1)
            if (current_page > 3) pages.push('...')
            const start = Math.max(2, current_page - 1)
            const end   = Math.min(last_page - 1, current_page + 1)
            for (let i = start; i <= end; i++) pages.push(i)
            if (current_page < last_page - 2) pages.push('...')
            pages.push(last_page)
        }
        return pages
    }

    // ===== COUNTS =====
    const overdueCount = useMemo(() => {
        const todayIso = toIsoDate(getToday())
        return rows.filter(r => r.status === 'Open' && r.due_date && r.due_date < todayIso).length
    }, [rows])

    const overdueThisWeekCount = useMemo(() => {
        const today = getToday()
        const todayIso = toIsoDate(today)
        const startIso = toIsoDate(new Date(today.getFullYear(), today.getMonth(), today.getDate() - today.getDay()))
        const endIso   = toIsoDate(new Date(today.getFullYear(), today.getMonth(), today.getDate() - today.getDay() + 6))
        return rows.filter(r =>
            r.status === 'Open' && r.due_date &&
            r.due_date < todayIso && r.due_date >= startIso && r.due_date <= endIso
        ).length
    }, [rows])

    const canEditRow          = (row) => permissions.canEdit && row.status !== 'Closed'
    const canDeleteRow        = (row) => permissions.canDelete && row.status === 'Open'
    const canUpdateStatusRow  = (row) => permissions.canEdit && row.status === 'Open'
    const isFormValid         = () => {
        const isDescEmpty = !form.desc || form.desc === '<p></p>' || form.desc.trim() === ''
        return !isDescEmpty
    }

    return (
        <div className="p-1 space-y-2">
            {/* BREADCRUMBS */}
            <nav className="flex items-center gap-1.5 text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 overflow-x-auto whitespace-nowrap pb-1">
                <button type="button" onClick={() => window.Livewire.navigate('/main-dashboard')}
                    className="inline-flex items-center gap-1.5 hover:text-blue-600 dark:hover:text-blue-400 transition-colors shrink-0">
                    Dashboard
                </button>
                <span className="text-zinc-300 dark:text-zinc-600 shrink-0">/</span>
                <span className="shrink-0 font-semibold text-black dark:text-white">Maintenance</span>
                <span className="text-zinc-300 dark:text-zinc-600 shrink-0">/</span>
                <span className="shrink-0 font-semibold text-black dark:text-white">UTY</span>
                <span className="text-zinc-300 dark:text-zinc-600 shrink-0">/</span>
                <span className="font-semibold text-black dark:text-white shrink-0">Project List</span>
            </nav>

            {/* HEADER */}
            <div className="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-3">
                <div>
                    <h1 className="text-xl sm:text-2xl font-bold text-zinc-800 dark:text-white leading-tight">Project List</h1>
                    <p className="text-sm text-zinc-500 dark:text-zinc-400 mt-1">UTY project list & follow-up</p>
                </div>
                <div className="flex items-center gap-2">
                    {permissions.canCreate && (
                        <button onClick={openCreate}
                            className="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition-all shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="w-4 h-4">
                                <path fillRule="evenodd" d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z" clipRule="evenodd" />
                            </svg>
                            Add Project
                        </button>
                    )}
                </div>
            </div>

            {/* FILTERS */}
            <div className="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 shadow-sm p-4 sm:p-5">
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div className="space-y-1.5">
                        <label className="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Date From</label>
                        <input type="date" value={filterDateFrom} onChange={e => setFilterDateFrom(e.target.value)}
                            className="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-800 text-zinc-800 dark:text-zinc-100 hover:border-zinc-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm cursor-pointer" />
                    </div>
                    <div className="space-y-1.5">
                        <label className="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Date To</label>
                        <input type="date" value={filterDateTo} onChange={e => setFilterDateTo(e.target.value)}
                            className="w-full px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-800 text-zinc-800 dark:text-zinc-100 hover:border-zinc-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm cursor-pointer" />
                    </div>
                    <div className="space-y-1.5">
                        <label className="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Status</label>
                        <select value={filterStatus} onChange={e => setFilterStatus(e.target.value)}
                            className="w-full appearance-none px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-800 text-zinc-800 dark:text-zinc-100 hover:border-zinc-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm cursor-pointer">
                            <option value="">All Statuses</option>
                            {options.statuses.map(s => <option key={s} value={s}>{s}</option>)}
                        </select>
                    </div>

                    {/* Overdue Toggle + Badge */}
                    <div className="space-y-1.5">
                        <label className="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Overdue</label>
                        <button type="button"
                            onClick={() => { const next = !filterOverdue; setFilterOverdue(next); if (next) setFilterOverdueThisWeek(false) }}
                            className={`relative w-full flex items-center justify-between gap-2 px-3 py-2 text-sm rounded-lg border transition-all shadow-sm ${
                                filterOverdue
                                    ? 'bg-red-50 border-red-300 text-red-700 dark:bg-red-900/30 dark:border-red-700 dark:text-red-300 font-semibold'
                                    : 'bg-white dark:bg-zinc-800 border-zinc-300 dark:border-zinc-600 text-zinc-700 dark:text-zinc-300 hover:border-zinc-400'
                            }`}>
                            <span className="inline-flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="w-4 h-4">
                                    <path fillRule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 6a.75.75 0 0 0-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 0 0 0-1.5h-3.75V6Z" clipRule="evenodd" />
                                </svg>
                                {filterOverdue ? 'Overdue' : 'All'}
                                {overdueCount > 0 && (
                                    <span className={`inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full text-[10px] font-bold ${
                                        filterOverdue ? 'bg-red-600 text-white' : 'bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-300'
                                    }`}>{overdueCount}</span>
                                )}
                            </span>
                            <span className={`relative inline-flex h-5 w-9 flex-shrink-0 rounded-full transition-colors ${filterOverdue ? 'bg-red-500' : 'bg-zinc-300 dark:bg-zinc-600'}`}>
                                <span className={`inline-block h-4 w-4 mt-0.5 rounded-full bg-white shadow transition-transform ${filterOverdue ? 'translate-x-4' : 'translate-x-0.5'}`}></span>
                            </span>
                        </button>
                    </div>

                    {/* Overdue This Week */}
                    <div className="space-y-1.5">
                        <label className="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Overdue This Week</label>
                        <button type="button"
                            onClick={() => { const next = !filterOverdueThisWeek; setFilterOverdueThisWeek(next); if (next) setFilterOverdue(false) }}
                            className={`relative w-full flex items-center justify-between gap-2 px-3 py-2 text-sm rounded-lg border transition-all shadow-sm ${
                                filterOverdueThisWeek
                                    ? 'bg-rose-50 border-rose-300 text-rose-700 dark:bg-rose-900/30 dark:border-rose-700 dark:text-rose-300 font-semibold'
                                    : 'bg-white dark:bg-zinc-800 border-zinc-300 dark:border-zinc-600 text-zinc-700 dark:text-zinc-300 hover:border-zinc-400'
                            }`}>
                            <span className="inline-flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="w-4 h-4">
                                    <path fillRule="evenodd" d="M6.75 2.25A.75.75 0 0 1 7.5 3v1.5h9V3A.75.75 0 0 1 18 3v1.5h.75a3 3 0 0 1 3 3v11.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V7.5a3 3 0 0 1 3-3H6V3a.75.75 0 0 1 .75-.75Zm13.5 9a1.5 1.5 0 0 0-1.5-1.5H5.25a1.5 1.5 0 0 0-1.5 1.5v7.5a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5v-7.5Z" clipRule="evenodd" />
                                </svg>
                                {filterOverdueThisWeek ? 'This Week' : 'Any'}
                                {overdueThisWeekCount > 0 && (
                                    <span className={`inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full text-[10px] font-bold ${
                                        filterOverdueThisWeek ? 'bg-rose-600 text-white' : 'bg-rose-100 text-rose-700 dark:bg-rose-900/50 dark:text-rose-300'
                                    }`}>{overdueThisWeekCount}</span>
                                )}
                            </span>
                            <span className={`relative inline-flex h-5 w-9 flex-shrink-0 rounded-full transition-colors ${filterOverdueThisWeek ? 'bg-rose-500' : 'bg-zinc-300 dark:bg-zinc-600'}`}>
                                <span className={`inline-block h-4 w-4 mt-0.5 rounded-full bg-white shadow transition-transform ${filterOverdueThisWeek ? 'translate-x-4' : 'translate-x-0.5'}`}></span>
                            </span>
                        </button>
                    </div>
                </div>

                {isFilterActive && (
                    <div className="flex justify-end mt-4 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                        <button onClick={resetFilters}
                            className="inline-flex items-center gap-1.5 text-xs px-3.5 py-2 rounded-lg font-medium border border-red-200 bg-red-50 text-red-600 hover:bg-red-100 dark:border-red-900/50 dark:bg-red-900/20 dark:text-red-400 transition-all shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" className="w-4 h-4">
                                <path fillRule="evenodd" d="M15.312 11.424a5.5 5.5 0 0 1-9.201 2.466l-.312-.311h2.433a.75.75 0 0 0 0-1.5H3.989a.75.75 0 0 0-.75.75v4.242a.75.75 0 0 0 1.5 0v-2.43l.31.31a7 7 0 0 0 11.712-3.138.75.75 0 0 0-1.449-.39Zm1.23-3.723a.75.75 0 0 0 .219-.53V2.929a.75.75 0 0 0-1.5 0V5.36l-.31-.31A7 7 0 0 0 3.239 8.188a.75.75 0 1 0 1.448.389A5.5 5.5 0 0 1 13.89 6.11l.311.31h-2.432a.75.75 0 0 0 0 1.5h4.243a.75.75 0 0 0 .53-.219Z" clipRule="evenodd" />
                            </svg>
                            Reset Filters
                        </button>
                    </div>
                )}
            </div>

            {/* TABLE */}
            <div className="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden shadow-sm">
                <div className="px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 border-b border-blue-800">
                    <div className="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="size-4 text-white">
                            <path d="M19.006 3.705a.75.75 0 1 0-.512-1.41L6 6.838V3a.75.75 0 0 0-.75-.75h-1.5A.75.75 0 0 0 3 3v4.93l-1.006.365a.75.75 0 0 0 .512 1.41l16.5-6Z" />
                            <path fillRule="evenodd" d="M3.019 11.114 18 5.667v3.421l4.006 1.457a.75.75 0 1 1-.512 1.41l-.494-.18v8.475h.75a.75.75 0 0 1 0 1.5H2.25a.75.75 0 0 1 0-1.5H3v-9.129l.019-.007ZM18 20.25v-9.566l1.5.546v9.02H18Zm-9-6a.75.75 0 0 0-.75.75v4.5c0 .414.336.75.75.75h3a.75.75 0 0 0 .75-.75V15a.75.75 0 0 0-.75-.75H9Z" clipRule="evenodd" />
                        </svg>
                        <span className="text-sm font-bold text-white whitespace-nowrap">Project List</span>
                    </div>
                </div>

                <div className="overflow-x-auto">
                    {loadingPage ? (
                        <div className="py-16 text-center text-sm text-zinc-400">Loading data...</div>
                    ) : filtered.length === 0 ? (
                        <div className="py-16 text-center text-sm text-zinc-400">No projects found</div>
                    ) : (
                        <table className="w-full text-sm min-w-[900px]">
                            <thead className="bg-zinc-50 dark:bg-zinc-800/40 border-b border-zinc-200 dark:border-zinc-700">
                                <tr>
                                    <th className="px-3 py-3 text-left text-xs uppercase tracking-wider font-semibold text-zinc-500">#</th>
                                    <th className="px-3 py-3 text-left text-xs uppercase tracking-wider font-semibold text-zinc-500">Date</th>
                                    <th className="px-3 py-3 text-left text-xs uppercase tracking-wider font-semibold text-zinc-500">PIC</th>
                                    <th className="px-3 py-3 text-left text-xs uppercase tracking-wider font-semibold text-zinc-500">Description</th>
                                    <th className="px-3 py-3 text-left text-xs uppercase tracking-wider font-semibold text-zinc-500">Remarks</th>
                                    <th className="px-3 py-3 text-left text-xs uppercase tracking-wider font-semibold text-zinc-500">Due Date</th>
                                    <th className="px-3 py-3 text-left text-xs uppercase tracking-wider font-semibold text-zinc-500">Status</th>
                                    <th className="px-3 py-3 text-center text-xs uppercase tracking-wider font-semibold text-zinc-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-zinc-100 dark:divide-zinc-800">
                                {filtered.map((row, idx) => (
                                    <tr key={row.id} className="hover:bg-blue-50/30 dark:hover:bg-blue-950/10 transition-colors">
                                        <td className="px-3 py-3 text-zinc-500 font-mono text-xs">
                                            {(pagination.current_page - 1) * pagination.per_page + idx + 1}
                                        </td>
                                        <td className="px-3 py-3 text-zinc-600 dark:text-zinc-400 text-xs whitespace-nowrap">{row.created_at}</td>
                                        <td className="px-3 py-3 text-zinc-600 dark:text-zinc-400 text-xs whitespace-nowrap">{row.pic_name}</td>

                                        {/* Description */}
                                        <td
                                            className="px-3 py-3 text-zinc-600 dark:text-zinc-400 text-xs max-w-[260px] cursor-help"
                                            onMouseEnter={(e) => {
                                                if (hasLongContent(row.desc)) {
                                                    const rect = e.currentTarget.getBoundingClientRect()
                                                    setHoverTooltip({ html: row.desc, x: rect.left, y: rect.bottom + 6 })
                                                }
                                            }}
                                            onMouseLeave={() => setHoverTooltip(null)}
                                        >
                                            <div className="line-clamp-3 whitespace-pre-line break-words font-medium">
                                                {renderPreview(row.desc)}
                                            </div>
                                        </td>

                                        {/* Remarks */}
                                        <td
                                            className="px-3 py-3 text-zinc-600 dark:text-zinc-400 text-xs max-w-[260px] cursor-help"
                                            onMouseEnter={(e) => {
                                                if (hasLongContent(row.remarks)) {
                                                    const rect = e.currentTarget.getBoundingClientRect()
                                                    setHoverTooltip({ html: row.remarks, x: rect.left, y: rect.bottom + 6 })
                                                }
                                            }}
                                            onMouseLeave={() => setHoverTooltip(null)}
                                        >
                                            <div className="line-clamp-3 whitespace-pre-line break-words">
                                                {renderPreview(row.remarks)}
                                            </div>
                                        </td>

                                        {/* Due Date */}
                                        <td className="px-3 py-3 text-xs whitespace-nowrap">
                                            {(() => {
                                                if (!row.due_date_display) return <span className="text-zinc-400">-</span>
                                                const todayIso = toIsoDate(getToday())
                                                const isOverdue = row.status === 'Open' && row.due_date && row.due_date < todayIso
                                                if (isOverdue) {
                                                    return (
                                                        <span title="Overdue!" className="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300 font-bold animate-pulse">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="w-3.5 h-3.5">
                                                                <path fillRule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003ZM12 8.25a.75.75 0 0 1 .75.75v3.75a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75Zm0 8.25a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" clipRule="evenodd" />
                                                            </svg>
                                                            {formatDisplayDate(row.due_date)}
                                                        </span>
                                                    )
                                                }
                                                return <span className={dueDateColor(row.due_date)}>{formatDisplayDate(row.due_date)}</span>
                                            })()}
                                        </td>

                                        {/* Status */}
                                        <td className="px-3 py-3">
                                            <span className={`px-2 py-1 rounded text-xs font-semibold whitespace-nowrap ${statusColor(row.status)}`}>
                                                {row.status}
                                            </span>
                                        </td>

                                        {/* Actions */}
                                        <td className="px-3 py-3 whitespace-nowrap">
                                            <div className="flex items-center justify-center gap-1.5">
                                                {canEditRow(row) && (
                                                    <div className="relative group flex items-center">
                                                        <button onClick={() => openEdit(row)}
                                                            className="p-1.5 rounded-md bg-amber-100 hover:bg-amber-200 text-amber-700 dark:bg-amber-900/40 dark:hover:bg-amber-900/60 dark:text-amber-300 transition-colors">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" className="size-4">
                                                                <path d="m5.433 13.917 1.262-3.155A4 4 0 0 1 7.58 9.42l6.92-6.918a2.121 2.121 0 0 1 3 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 0 1-.65-.65Z" />
                                                                <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0 0 10 3H4.75A2.75 2.75 0 0 0 2 5.75v9.5A2.75 2.75 0 0 0 4.75 18h9.5A2.75 2.75 0 0 0 17 15.25V10a.75.75 0 0 0-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5Z" />
                                                            </svg>
                                                        </button>
                                                        <div className="absolute bottom-full mb-1.5 left-1/2 -translate-x-1/2 hidden group-hover:block z-50">
                                                            <div className="bg-zinc-800 text-white text-[10px] font-semibold px-2 py-1 rounded whitespace-nowrap shadow-xl">Edit</div>
                                                        </div>
                                                    </div>
                                                )}

                                                {canUpdateStatusRow(row) && (
                                                    <div className="relative group flex items-center">
                                                        <button onClick={() => openStatusModal(row)}
                                                            className="p-1.5 rounded-md bg-indigo-100 hover:bg-indigo-200 text-indigo-700 dark:bg-indigo-900/40 dark:hover:bg-indigo-900/60 dark:text-indigo-300 transition-colors">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" className="size-4">
                                                                <path fillRule="evenodd" d="M15.312 11.424a5.5 5.5 0 0 1-9.201 2.466l-.312-.311h2.433a.75.75 0 0 0 0-1.5H3.989a.75.75 0 0 0-.75.75v4.242a.75.75 0 0 0 1.5 0v-2.43l.31.31a7 7 0 0 0 11.712-3.138.75.75 0 0 0-1.449-.39Zm1.23-3.723a.75.75 0 0 0 .219-.53V2.929a.75.75 0 0 0-1.5 0V5.36l-.31-.31A7 7 0 0 0 3.239 8.188a.75.75 0 1 0 1.448.389A5.5 5.5 0 0 1 13.89 6.11l.311.31h-2.432a.75.75 0 0 0 0 1.5h4.243a.75.75 0 0 0 .53-.219Z" clipRule="evenodd" />
                                                            </svg>
                                                        </button>
                                                        <div className="absolute bottom-full mb-1.5 left-1/2 -translate-x-1/2 hidden group-hover:block z-50">
                                                            <div className="bg-zinc-800 text-white text-[10px] font-semibold px-2 py-1 rounded whitespace-nowrap shadow-xl">Update Status</div>
                                                        </div>
                                                    </div>
                                                )}

                                                {canDeleteRow(row) && (
                                                    <div className="relative group flex items-center">
                                                        <button onClick={() => openDeleteConfirm(row)}
                                                            className="p-1.5 rounded-md bg-red-100 hover:bg-red-200 text-red-700 dark:bg-red-900/40 dark:hover:bg-red-900/60 dark:text-red-300 transition-colors">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" className="size-4">
                                                                <path fillRule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clipRule="evenodd" />
                                                            </svg>
                                                        </button>
                                                        <div className="absolute bottom-full mb-1.5 left-1/2 -translate-x-1/2 hidden group-hover:block z-50">
                                                            <div className="bg-zinc-800 text-white text-[10px] font-semibold px-2 py-1 rounded whitespace-nowrap shadow-xl">Delete</div>
                                                        </div>
                                                    </div>
                                                )}

                                                {row.status === 'Closed' && (
                                                    <span className="text-xs text-zinc-400 italic">Closed</span>
                                                )}
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    )}
                </div>

                {/* PAGINATION */}
                {pagination.last_page > 1 && (
                    <div className="px-4 py-3 bg-zinc-50 dark:bg-zinc-800/40 border-t border-zinc-200 dark:border-zinc-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div className="text-sm text-zinc-500 dark:text-zinc-400 text-center sm:text-left whitespace-nowrap">
                            Showing <strong>{pagination.from ?? 0}</strong> - <strong>{pagination.to ?? 0}</strong> of <strong>{pagination.total}</strong> entries
                        </div>
                        <div className="flex items-center justify-center sm:justify-end gap-1 flex-wrap">
                            <button onClick={() => gotoPage(pagination.current_page - 1)}
                                disabled={pagination.current_page === 1 || loadingPage}
                                className="px-3 py-1.5 text-sm rounded-lg border border-zinc-300 dark:border-zinc-600 hover:bg-zinc-100 text-zinc-700 dark:text-zinc-300 disabled:opacity-40">Prev</button>
                            {getPageNumbers().map((p, idx) =>
                                p === '...' ? (
                                    <span key={`dots-${idx}`} className="px-2 text-zinc-400 text-sm">...</span>
                                ) : (
                                    <button key={p} onClick={() => gotoPage(p)} disabled={loadingPage}
                                        className={`min-w-[34px] px-2.5 py-1.5 text-sm rounded-lg border transition-all ${
                                            p === pagination.current_page
                                                ? 'bg-blue-600 border-blue-600 text-white font-bold'
                                                : 'border-zinc-300 dark:border-zinc-600 hover:bg-zinc-100 text-zinc-700 dark:text-zinc-300'
                                        }`}>{p}</button>
                                )
                            )}
                            <button onClick={() => gotoPage(pagination.current_page + 1)}
                                disabled={pagination.current_page === pagination.last_page || loadingPage}
                                className="px-3 py-1.5 text-sm rounded-lg border border-zinc-300 dark:border-zinc-600 hover:bg-zinc-100 text-zinc-700 dark:text-zinc-300 disabled:opacity-40">Next</button>
                        </div>
                    </div>
                )}
            </div>

            {/* MODAL FORM */}
            {showModal && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/60 dark:bg-black/80 backdrop-blur-sm p-4 overflow-y-auto">
                    <div className="w-full max-w-2xl bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl overflow-hidden border border-zinc-200 dark:border-zinc-700 my-8">
                        <div className="px-5 py-4 bg-gradient-to-r from-blue-600 to-blue-700 flex justify-between items-center">
                            <h2 className="text-base font-bold text-white">{form.id ? 'Edit Project' : 'Add Project'}</h2>
                            <button onClick={() => setShowModal(false)} className="text-white/80 hover:text-white p-1 rounded hover:bg-white/20">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" className="w-5 h-5">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <form onSubmit={handleSave} className="p-5 space-y-4 max-h-[70vh] overflow-y-auto">
                            {/* Description */}
                            <div>
                                <label className="block text-sm font-semibold text-zinc-700 dark:text-zinc-200 mb-1.5">Description <span className="text-red-500">*</span></label>
                                <RichTextEditor value={form.desc} onChange={(html) => setForm(prev => ({ ...prev, desc: html }))} placeholder="Describe the project..." />
                            </div>

                            {/* Remarks */}
                            <div>
                                <label className="block text-sm font-semibold text-zinc-700 dark:text-zinc-200 mb-1.5">Remarks</label>
                                <RichTextEditor value={form.remarks} onChange={(html) => setForm(prev => ({ ...prev, remarks: html }))} placeholder="Additional remarks..." />
                            </div>

                            {/* Due Date */}
                            <div>
                                <label className="block text-sm font-semibold text-zinc-700 dark:text-zinc-200 mb-1.5">Due Date</label>
                                <div className="relative">
                                    <button type="button" onClick={openDatePicker}
                                        className="w-full flex items-center justify-between gap-2 px-3 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-800 text-left hover:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                                        <span className={form.due_date ? 'text-zinc-800 dark:text-zinc-100' : 'text-zinc-400 dark:text-zinc-500'}>
                                            {form.due_date ? formatDisplayDate(form.due_date) : 'Select due date...'}
                                        </span>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="w-5 h-5 text-zinc-400 flex-shrink-0">
                                            <path fillRule="evenodd" d="M6.75 2.25A.75.75 0 0 1 7.5 3v1.5h9V3A.75.75 0 0 1 18 3v1.5h.75a3 3 0 0 1 3 3v11.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V7.5a3 3 0 0 1 3-3H6V3a.75.75 0 0 1 .75-.75Zm13.5 9a1.5 1.5 0 0 0-1.5-1.5H5.25a1.5 1.5 0 0 0-1.5 1.5v7.5a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5v-7.5Z" clipRule="evenodd" />
                                        </svg>
                                    </button>
                                    {form.due_date && (
                                        <button type="button" onClick={clearDate}
                                            className="absolute right-9 top-1/2 -translate-y-1/2 p-1 rounded text-zinc-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors" title="Clear date">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" className="w-4 h-4">
                                                <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                                            </svg>
                                        </button>
                                    )}
                                </div>
                            </div>

                            <div className="flex justify-end gap-2 pt-3 border-t border-zinc-200 dark:border-zinc-700">
                                <button type="button" onClick={() => setShowModal(false)}
                                    className="px-4 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-600 text-zinc-700 dark:text-zinc-300 font-semibold hover:bg-zinc-100 dark:hover:bg-zinc-700 transition-colors">Cancel</button>
                                <button type="submit" disabled={saving || !isFormValid()}
                                    className="px-4 py-2 text-sm rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors shadow-sm">
                                    {saving ? 'Saving...' : 'Save'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* MODAL UPDATE STATUS */}
            {showStatusModal && statusTarget && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
                    <div className="w-full max-w-md bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl overflow-hidden">
                        <div className="px-5 py-4 bg-gradient-to-r from-indigo-600 to-indigo-700 flex justify-between items-center">
                            <h2 className="text-base font-bold text-white">Update Status</h2>
                            <button onClick={() => setShowStatusModal(false)} className="text-white/80 hover:text-white p-1 rounded hover:bg-white/20">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" className="w-5 h-5">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div className="p-5 space-y-4">
                            <p className="text-sm text-zinc-600 dark:text-zinc-400">
                                Current: <span className={`px-2 py-0.5 rounded text-xs font-semibold ${statusColor(statusTarget.status)}`}>{statusTarget.status}</span>
                            </p>
                            {statusValue === 'Closed' && (
                                <div className="p-3 rounded-lg bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-xs text-amber-700 dark:text-amber-300">
                                    Setelah status diubah ke <strong>Closed</strong>, record tidak dapat diedit, dihapus, atau diubah lagi.
                                </div>
                            )}
                            <div>
                                <label className="block text-sm font-semibold text-zinc-700 dark:text-zinc-200 mb-2">Set to</label>
                                <div className="grid grid-cols-1 gap-2">
                                    {[
                                        { value: 'Open', label: 'Open', desc: 'Masih berjalan / belum ditutup', active: 'bg-blue-600 border-blue-600 text-white shadow', hover: 'hover:border-blue-400', iconColorActive: 'text-white', iconColorIdle: 'text-blue-600 dark:text-blue-400',
                                          icon: (<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="size-5"><path fillRule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 6a.75.75 0 0 0-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 0 0 0-1.5h-3.75V6Z" clipRule="evenodd" /></svg>) },
                                        { value: 'Closed', label: 'Closed', desc: 'Final — tidak bisa diubah lagi', active: 'bg-emerald-600 border-emerald-600 text-white shadow', hover: 'hover:border-emerald-400', iconColorActive: 'text-white', iconColorIdle: 'text-emerald-600 dark:text-emerald-400',
                                          icon: (<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="size-5"><path fillRule="evenodd" d="M12 1.5a5.25 5.25 0 0 0-5.25 5.25v3a3 3 0 0 0-3 3v6.75a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3v-6.75a3 3 0 0 0-3-3v-3c0-2.9-2.35-5.25-5.25-5.25Zm3.75 8.25v-3a3.75 3.75 0 1 0-7.5 0v3h7.5Z" clipRule="evenodd" /></svg>) },
                                    ].map(opt => {
                                        const isActive = statusValue === opt.value
                                        const isCurrent = statusTarget.status === opt.value
                                        return (
                                            <button key={opt.value} type="button" onClick={() => setStatusValue(opt.value)} disabled={isCurrent}
                                                className={`flex items-center gap-3 px-4 py-3 rounded-lg text-sm border-2 text-left transition-all ${
                                                    isActive
                                                        ? opt.active
                                                        : isCurrent
                                                            ? 'bg-zinc-100 dark:bg-zinc-800/60 border-zinc-200 dark:border-zinc-700 text-zinc-400 dark:text-zinc-500 cursor-not-allowed opacity-70'
                                                            : `bg-white dark:bg-zinc-800 border-zinc-300 dark:border-zinc-600 text-zinc-700 dark:text-zinc-300 ${opt.hover}`
                                                }`}>
                                                <span className={`flex-shrink-0 ${isActive ? opt.iconColorActive : isCurrent ? 'text-zinc-400 dark:text-zinc-500' : opt.iconColorIdle}`}>{opt.icon}</span>
                                                <span className="flex-1">
                                                    <span className="block font-semibold">
                                                        {opt.label}
                                                        {isCurrent && <span className="ml-2 text-[10px] font-normal italic opacity-80">(current)</span>}
                                                    </span>
                                                    <span className={`block text-xs ${isActive ? 'text-white/80' : 'text-zinc-500 dark:text-zinc-400'}`}>{opt.desc}</span>
                                                </span>
                                            </button>
                                        )
                                    })}
                                </div>
                            </div>
                            <div className="flex justify-end gap-2 pt-3 border-t border-zinc-200 dark:border-zinc-700">
                                <button type="button" onClick={() => setShowStatusModal(false)}
                                    className="px-4 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-600 text-zinc-700 dark:text-zinc-300 font-semibold hover:bg-zinc-100">Cancel</button>
                                <button onClick={confirmUpdateStatus} disabled={updatingStatus || statusValue === statusTarget.status}
                                    className="px-4 py-2 text-sm rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 disabled:opacity-60 disabled:cursor-not-allowed">
                                    {updatingStatus ? 'Updating...' : 'Update'}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* MODAL DATE PICKER */}
            {showDatePicker && (
                <div className="fixed inset-0 z-[70] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" onClick={() => setShowDatePicker(false)}>
                    <div className="w-full max-w-sm bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl overflow-hidden border border-zinc-200 dark:border-zinc-700" onClick={(e) => e.stopPropagation()}>
                        <div className="px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 flex justify-between items-center">
                            <h2 className="text-sm font-bold text-white">Select Due Date</h2>
                            <button onClick={() => setShowDatePicker(false)} className="text-white/80 hover:text-white p-1 rounded hover:bg-white/20">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" className="w-4 h-4">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div className="flex items-center justify-between px-4 py-3 border-b border-zinc-200 dark:border-zinc-700">
                            <button type="button" onClick={prevMonth}
                                className="p-1.5 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 active:scale-95 text-zinc-600 dark:text-zinc-300 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" className="w-4 h-4">
                                    <path fillRule="evenodd" d="M12.79 5.23a.75.75 0 0 1-.02 1.06L8.832 10l3.938 3.71a.75.75 0 1 1-1.04 1.08l-4.5-4.25a.75.75 0 0 1 0-1.08l4.5-4.25a.75.75 0 0 1 1.06.02Z" clipRule="evenodd" />
                                </svg>
                            </button>
                            <div className="text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                                {calendarMonth.toLocaleDateString('en-GB', { month: 'long', year: 'numeric' })}
                            </div>
                            <button type="button" onClick={nextMonth}
                                className="p-1.5 rounded-lg hover:bg-zinc-100 dark:hover:bg-zinc-800 active:scale-95 text-zinc-600 dark:text-zinc-300 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" className="w-4 h-4">
                                    <path fillRule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clipRule="evenodd" />
                                </svg>
                            </button>
                        </div>
                        <div className="grid grid-cols-7 px-3 pt-2 pb-1">
                            {['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'].map(d => (
                                <div key={d} className="text-center text-[10px] font-semibold uppercase tracking-wider text-zinc-400">{d}</div>
                            ))}
                        </div>
                        <div className="grid grid-cols-7 gap-1 px-3 pb-3">
                            {buildCalendarDays().map(({ date, inMonth }, idx) => {
                                const iso = toIsoDate(date)
                                const isSelected = form.due_date === iso
                                const disabled = isDateDisabled(date)
                                const todayIso = toIsoDate(getToday())
                                const isToday = iso === todayIso
                                const isPast = disabled && !isToday

                                let btnClass = 'aspect-square flex items-center justify-center text-xs rounded-lg border transition-all duration-150 select-none '
                                if (disabled) {
                                    btnClass += 'border-transparent text-zinc-300 dark:text-zinc-600 cursor-not-allowed opacity-50 '
                                } else if (isSelected) {
                                    btnClass += 'bg-blue-600 border-blue-600 text-white font-bold shadow-lg shadow-blue-500/30 scale-105 '
                                } else if (isToday) {
                                    btnClass += 'border-blue-400 bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-semibold hover:bg-blue-100 dark:hover:bg-blue-900/40 hover:scale-105 active:scale-95 cursor-pointer '
                                } else {
                                    btnClass += 'border-transparent text-zinc-700 dark:text-zinc-200 hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:border-blue-300 dark:hover:border-blue-700 hover:text-blue-700 dark:hover:text-blue-300 hover:scale-105 active:scale-95 hover:shadow-sm cursor-pointer '
                                }
                                if (!inMonth) btnClass += 'opacity-40 '

                                return (
                                    <button key={idx} type="button" onClick={() => !disabled && selectDate(date)} disabled={disabled}
                                        title={isPast ? 'Past date' : toIsoDate(date)} className={btnClass}>
                                        <span className="relative">
                                            {date.getDate()}
                                            {isToday && !isSelected && (
                                                <span className="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1 h-1 rounded-full bg-blue-500"></span>
                                            )}
                                        </span>
                                    </button>
                                )
                            })}
                        </div>
                        <div className="px-4 py-3 bg-zinc-50 dark:bg-zinc-800/40 border-t border-zinc-200 dark:border-zinc-700 flex justify-between items-center">
                            <button type="button" onClick={clearDate} className="text-xs font-semibold text-zinc-500 hover:text-red-500 transition-colors">Clear</button>
                            <button type="button" onClick={gotoToday} className="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 transition-colors">Today</button>
                        </div>
                    </div>
                </div>
            )}

            {/* MODAL DELETE */}
            {showDeleteModal && deleteTarget && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
                    <div className="w-full max-w-sm bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl overflow-hidden">
                        <div className="p-5 text-center">
                            <h3 className="text-lg font-bold text-zinc-800 dark:text-white">Delete Project?</h3>
                            <p className="text-sm text-zinc-500 mt-2">Hapus data project list ini?</p>
                        </div>
                        <div className="flex justify-end gap-2 px-5 py-3 bg-zinc-50 dark:bg-zinc-800/40 border-t border-zinc-200 dark:border-zinc-700">
                            <button onClick={() => setShowDeleteModal(false)}
                                className="px-4 py-2 text-sm rounded-lg border border-zinc-300 dark:border-zinc-600 text-zinc-700 dark:text-zinc-300 font-semibold hover:bg-zinc-100">Cancel</button>
                            <button onClick={confirmDelete} disabled={!!deletingId}
                                className="px-4 py-2 text-sm rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold disabled:opacity-60">
                                {deletingId ? 'Deleting...' : 'Yes, Delete'}
                            </button>
                        </div>
                    </div>
                </div>
            )}

            {/* TOOLTIP (PORTAL) */}
            {hoverTooltip && typeof document !== 'undefined' && createPortal(
                <div
                    className="fixed w-[420px] max-h-64 overflow-y-auto rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 shadow-2xl p-3 text-xs text-zinc-700 dark:text-zinc-200 pointer-events-none"
                    style={{
                        zIndex: 9999,
                        left: Math.max(8, Math.min(hoverTooltip.x, window.innerWidth - 440)),
                        top: Math.max(8, Math.min(hoverTooltip.y, window.innerHeight - 280)),
                    }}
                >
                    <div className="prose prose-sm dark:prose-invert max-w-none break-words [&_ul]:list-disc [&_ul]:pl-4 [&_ol]:list-decimal [&_ol]:pl-4 [&_p]:my-1"
                        dangerouslySetInnerHTML={{ __html: hoverTooltip.html || '' }} />
                </div>,
                document.body
            )}

            {/* TOAST */}
            {toast && (
                <div className={`fixed bottom-6 right-6 z-50 px-4 py-3 rounded-xl shadow-2xl text-white text-sm font-semibold ${toast.type === 'error' ? 'bg-red-600' : 'bg-emerald-600'}`}>
                    {toast.message}
                </div>
            )}
        </div>
    )
}