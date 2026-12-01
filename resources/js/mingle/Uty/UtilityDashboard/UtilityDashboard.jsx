import React, { useState, useEffect, useRef } from 'react'
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    BarElement,
    Title as ChartTitle,
    Tooltip,
    Legend,
} from 'chart.js'
import { Bar } from 'react-chartjs-2'

ChartJS.register(CategoryScale, LinearScale, BarElement, ChartTitle, Tooltip, Legend)

/* =========================================================
 *  ICONS
 * ========================================================= */
function IconClipboardDocumentList({ className = 'w-5 h-5' }) {
    return (
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            strokeWidth="1.8" stroke="currentColor" className={className}>
            <path strokeLinecap="round" strokeLinejoin="round"
                d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
        </svg>
    )
}

function IconExclamationTriangle({ className = 'w-5 h-5' }) {
    return (
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            strokeWidth="1.8" stroke="currentColor" className={className}>
            <path strokeLinecap="round" strokeLinejoin="round"
                d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
        </svg>
    )
}

function IconFolder({ className = 'w-5 h-5' }) {
    return (
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            strokeWidth="1.8" stroke="currentColor" className={className}>
            <path strokeLinecap="round" strokeLinejoin="round"
                d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
        </svg>
    )
}

function IconChevronLeft({ className = 'w-4 h-4' }) {
    return (
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            strokeWidth="2" stroke="currentColor" className={className}>
            <path strokeLinecap="round" strokeLinejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
        </svg>
    )
}

function IconChevronRight({ className = 'w-4 h-4' }) {
    return (
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            strokeWidth="2" stroke="currentColor" className={className}>
            <path strokeLinecap="round" strokeLinejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
        </svg>
    )
}

/* =========================================================
 *  SCROLLABLE TABS
 * ========================================================= */
function ScrollableTabs({ tabs, activeTab, onChange }) {
    const scrollRef = useRef(null)
    const [canScrollLeft, setCanScrollLeft]   = useState(false)
    const [canScrollRight, setCanScrollRight] = useState(false)

    const updateArrows = () => {
        const el = scrollRef.current
        if (!el) return
        setCanScrollLeft(el.scrollLeft > 4)
        setCanScrollRight(el.scrollLeft + el.clientWidth < el.scrollWidth - 4)
    }

    useEffect(() => {
        updateArrows()
        const el = scrollRef.current
        if (!el) return
        el.addEventListener('scroll', updateArrows)
        window.addEventListener('resize', updateArrows)
        return () => {
            el.removeEventListener('scroll', updateArrows)
            window.removeEventListener('resize', updateArrows)
        }
    }, [tabs.length])

    const scrollBy = (dir) => {
        const el = scrollRef.current
        if (!el) return
        el.scrollBy({ left: dir * 220, behavior: 'smooth' })
    }

    const dragState = useRef({ isDown: false, startX: 0, scrollLeft: 0 })

    const onMouseDown = (e) => {
        const el = scrollRef.current
        if (!el) return
        dragState.current = { isDown: true, startX: e.pageX - el.offsetLeft, scrollLeft: el.scrollLeft }
        el.style.cursor = 'grabbing'
    }
    const onMouseMove = (e) => {
        const el = scrollRef.current
        if (!el || !dragState.current.isDown) return
        e.preventDefault()
        const x    = e.pageX - el.offsetLeft
        const walk = x - dragState.current.startX
        el.scrollLeft = dragState.current.scrollLeft - walk
    }
    const onMouseUpOrLeave = () => {
        dragState.current.isDown = false
        const el = scrollRef.current
        if (el) el.style.cursor = 'grab'
    }

    return (
        <div className="relative max-w-fit">
            {canScrollLeft && (
                <button
                    type="button"
                    onClick={() => scrollBy(-1)}
                    className="absolute -left-2 top-1/2 -translate-y-1/2 z-10 w-6 h-6 flex items-center justify-center rounded-full bg-white dark:bg-zinc-700 border border-zinc-200 dark:border-zinc-600 shadow text-zinc-600 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-600"
                    aria-label="Scroll left"
                >
                    <IconChevronLeft className="w-3.5 h-3.5" />
                </button>
            )}

            <div className="bg-zinc-100 dark:bg-zinc-800/80 p-1.5 rounded-full border border-zinc-200 dark:border-zinc-700 shadow-sm overflow-hidden">
                <div
                    ref={scrollRef}
                    onMouseDown={onMouseDown}
                    onMouseMove={onMouseMove}
                    onMouseUp={onMouseUpOrLeave}
                    onMouseLeave={onMouseUpOrLeave}
                    className="flex items-stretch gap-1.5 overflow-x-auto scroll-smooth select-none cursor-grab [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden max-w-[300px] sm:max-w-[400px] md:max-w-none"
                >
                    {tabs.map(tab => {
                        const Icon = tab.icon
                        const isActive = activeTab === tab.id
                        return (
                            <button
                                key={tab.id}
                                onClick={() => onChange(tab.id)}
                                className={`group flex items-center gap-2 shrink-0 px-5 py-2 rounded-full text-sm font-semibold transition-all whitespace-nowrap ${
                                    isActive
                                        ? 'bg-blue-600 dark:bg-blue-500 text-white shadow-sm'
                                        : 'text-zinc-500 dark:text-zinc-400 hover:text-zinc-800 dark:hover:text-zinc-200 hover:bg-white/60 dark:hover:bg-zinc-900/50'
                                }`}
                            >
                                <Icon className={`w-4 h-4 ${isActive ? 'text-white' : 'text-zinc-400 dark:text-zinc-500 group-hover:text-zinc-600 dark:group-hover:text-zinc-300'}`} />
                                <span>{tab.label}</span>
                            </button>
                        )
                    })}
                </div>
            </div>

            {canScrollRight && (
                <button
                    type="button"
                    onClick={() => scrollBy(1)}
                    className="absolute -right-2 top-1/2 -translate-y-1/2 z-10 w-6 h-6 flex items-center justify-center rounded-full bg-white dark:bg-zinc-700 border border-zinc-200 dark:border-zinc-600 shadow text-zinc-600 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-600"
                    aria-label="Scroll right"
                >
                    <IconChevronRight className="w-3.5 h-3.5" />
                </button>
            )}
        </div>
    )
}

/* =========================================================
 *  CALENDAR HEATMAP (daily count + overdue/upcoming markers)
 * ========================================================= */
function CalendarHeatmap({ calendar, type = 'finding' }) {
    if (!calendar || !calendar.days?.length) return null

    const {
        monthLabel,
        weekLabels = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
        days = [],
        maxCount = 0,
    } = calendar

    // Heat intensity based on count
    const heatClass = (count) => {
        if (count === 0) return 'bg-zinc-50 dark:bg-zinc-800/40 text-zinc-400 dark:text-zinc-500'
        const ratio = maxCount > 0 ? count / maxCount : 0
        if (ratio >= 0.75) return 'bg-blue-600 text-white ring-2 ring-blue-300 dark:ring-blue-700'
        if (ratio >= 0.5)  return 'bg-blue-500 text-white'
        if (ratio >= 0.25) return 'bg-blue-300 dark:bg-blue-700 text-blue-900 dark:text-blue-100'
        return 'bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-200'
    }

    return (
        <div className="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm overflow-hidden">
            <div className="px-5 py-4 border-b border-zinc-200 dark:border-zinc-700 bg-blue-50 dark:bg-blue-900/20 flex items-center justify-between">
                <h2 className="text-sm font-bold text-blue-800 dark:text-blue-300">
                    Daily Calendar — {monthLabel}
                </h2>
                <div className="flex items-center gap-3 text-[10px] font-semibold">
                    <span className="flex items-center gap-1">
                        <span className="w-2 h-2 rounded-full bg-red-500"></span>
                        <span className="text-zinc-600 dark:text-zinc-400">Overdue</span>
                    </span>
                    <span className="flex items-center gap-1">
                        <span className="w-2 h-2 rounded-full bg-amber-500"></span>
                        <span className="text-zinc-600 dark:text-zinc-400">Due Today</span>
                    </span>
                    <span className="flex items-center gap-1">
                        <span className="w-2 h-2 rounded-full bg-indigo-500"></span>
                        <span className="text-zinc-600 dark:text-zinc-400">Upcoming</span>
                    </span>
                </div>
            </div>

            <div className="p-4">
                {/* Weekday headers */}
                <div className="grid grid-cols-7 gap-1.5 mb-2">
                    {weekLabels.map((w) => (
                        <div key={w} className="text-center text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500 py-1">
                            {w}
                        </div>
                    ))}
                </div>

                {/* Day grid */}
                <div className="grid grid-cols-7 gap-1.5">
                    {days.map((d) => {
                        const inMonth = d.inMonth
                        const base = 'relative aspect-square rounded-lg flex flex-col items-center justify-center text-xs font-semibold transition-all'
                        const heat = inMonth ? heatClass(d.count) : 'bg-transparent text-zinc-300 dark:text-zinc-700'
                        const todayRing = d.isToday ? 'ring-2 ring-offset-1 ring-indigo-500 dark:ring-offset-zinc-900' : ''

                        return (
                            <div
                                key={d.date}
                                className={`${base} ${heat} ${todayRing} ${!inMonth ? 'opacity-40' : ''}`}
                                title={`${d.date} — ${d.count} item(s)${d.overdue ? ` · ${d.overdue} overdue` : ''}${d.due_today ? ` · ${d.due_today} due today` : ''}${d.upcoming ? ` · ${d.upcoming} upcoming` : ''}`}
                            >
                                <span className={`text-[11px] leading-none ${d.count > 0 && inMonth ? 'opacity-90' : ''}`}>
                                    {d.day}
                                </span>
                                {d.count > 0 && inMonth && (
                                    <span className="text-[13px] font-extrabold leading-none mt-0.5">{d.count}</span>
                                )}

                                {/* Alert dots */}
                                {inMonth && (d.overdue > 0 || d.due_today > 0 || d.upcoming > 0) && (
                                    <div className="absolute -top-0.5 -right-0.5 flex gap-0.5">
                                        {d.overdue > 0 && (
                                            <span className="w-2 h-2 rounded-full bg-red-500 ring-1 ring-white dark:ring-zinc-900"></span>
                                        )}
                                        {d.due_today > 0 && (
                                            <span className="w-2 h-2 rounded-full bg-amber-500 ring-1 ring-white dark:ring-zinc-900 animate-pulse"></span>
                                        )}
                                        {d.upcoming > 0 && d.overdue === 0 && d.due_today === 0 && (
                                            <span className="w-2 h-2 rounded-full bg-indigo-500 ring-1 ring-white dark:ring-zinc-900"></span>
                                        )}
                                    </div>
                                )}
                            </div>
                        )
                    })}
                </div>

                {/* Legend / summary */}
                <div className="flex items-center justify-between mt-4 pt-3 border-t border-zinc-100 dark:border-zinc-800">
                    <div className="flex items-center gap-2 text-[10px] text-zinc-500 dark:text-zinc-400">
                        <span>Less</span>
                        <span className="w-3 h-3 rounded bg-zinc-100 dark:bg-zinc-800"></span>
                        <span className="w-3 h-3 rounded bg-blue-100 dark:bg-blue-900/50"></span>
                        <span className="w-3 h-3 rounded bg-blue-300 dark:bg-blue-700"></span>
                        <span className="w-3 h-3 rounded bg-blue-500"></span>
                        <span className="w-3 h-3 rounded bg-blue-600"></span>
                        <span>More</span>
                    </div>
                    <span className="text-[10px] font-semibold text-zinc-500 dark:text-zinc-400">
                        Max/day: <span className="text-blue-600 dark:text-blue-400">{maxCount}</span>
                    </span>
                </div>
            </div>
        </div>
    )
}

/* =========================================================
 *  MAIN
 * ========================================================= */
export default function UtilityDashboard({ wire, mingleData }) {
    const [activeTab, setActiveTab] = useState('daily')
    const [data, setData] = useState(mingleData ?? {})
    const [month, setMonth] = useState(mingleData?.currentMonth ?? new Date().getMonth() + 1)
    const [year, setYear]   = useState(mingleData?.currentYear ?? new Date().getFullYear())
    const [loading, setLoading] = useState(false)

    const isFirstRender = useRef(true)

    const availableYears = data?.availableYears ?? []
    const months = [
        { value: 1, label: 'January' }, { value: 2, label: 'February' },
        { value: 3, label: 'March' }, { value: 4, label: 'April' },
        { value: 5, label: 'May' }, { value: 6, label: 'June' },
        { value: 7, label: 'July' }, { value: 8, label: 'August' },
        { value: 9, label: 'September' }, { value: 10, label: 'October' },
        { value: 11, label: 'November' }, { value: 12, label: 'December' },
    ]

    const handleFilterChange = async (newMonth, newYear) => {
        setLoading(true)
        try {
            const result = await wire.changeFilter(newMonth, newYear)
            if (result?.dailyReport && result?.findingAbnormality) {
                setData(result)
            } else {
                console.warn('Invalid changeFilter response:', result)
            }
        } catch (e) {
            console.error('Failed to load data', e)
        } finally {
            setLoading(false)
        }
    }

    useEffect(() => {
        if (isFirstRender.current) {
            isFirstRender.current = false
            return
        }
        handleFilterChange(month, year)
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [month, year])

    const tabs = [
        {
            id: 'daily',
            label: 'Daily Report',
            icon: IconClipboardDocumentList,
            title: 'Daily Report Dashboard',
            subtitle: 'Summary of utility patrol daily reports',
        },
        {
            id: 'abnormal',
            label: 'Finding Abnormality',
            icon: IconExclamationTriangle,
            title: 'Finding Abnormality Dashboard',
            subtitle: 'Summary of utility abnormality findings & follow-up',
        },
        {
            id: 'project',
            label: 'Project List',
            icon: IconFolder,
            title: 'Project List Dashboard',
            subtitle: 'UTY project progress, due date & completion summary',
        },
    ]

    const activeTabMeta = tabs.find(t => t.id === activeTab) ?? tabs[0]

    return (
        <div className="p-1">
            {/* TAB HEADER + GLOBAL FILTER */}
            <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-3 mb-3">
                <ScrollableTabs
                    tabs={tabs}
                    activeTab={activeTab}
                    onChange={setActiveTab}
                />

                <div className="flex items-center gap-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 p-1.5 rounded-xl shadow-sm shrink-0">
                    <select value={month} onChange={(e) => setMonth(Number(e.target.value))}
                        className="px-3 py-1.5 text-sm rounded-lg border-none bg-zinc-50 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-100 focus:ring-2 focus:ring-blue-500 cursor-pointer font-medium">
                        {months.map(m => <option key={m.value} value={m.value}>{m.label}</option>)}
                    </select>
                    <select value={year} onChange={(e) => setYear(Number(e.target.value))}
                        className="px-3 py-1.5 text-sm rounded-lg border-none bg-zinc-50 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-100 focus:ring-2 focus:ring-blue-500 cursor-pointer font-medium">
                        {availableYears.length > 0
                            ? availableYears.map(y => <option key={y} value={y}>{y}</option>)
                            : <option value={year}>{year}</option>}
                    </select>
                </div>
            </div>

            {/* HEADER DI BAWAH TAB */}
            <div className="mb-3">
                <h1 className="text-xl sm:text-2xl font-bold text-zinc-800 dark:text-white leading-tight">
                    {activeTabMeta.title}
                </h1>
                <p className="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                    {activeTabMeta.subtitle}
                </p>
            </div>

            {/* TAB CONTENT */}
            <div className={loading ? 'opacity-50 pointer-events-none' : ''}>
                {activeTab === 'daily' && data?.dailyReport && (
                    <DailyReportView data={data.dailyReport} month={month} year={year} />
                )}
                {activeTab === 'abnormal' && data?.findingAbnormality && (
                    <FindingAbnormalityView data={data.findingAbnormality} month={month} year={year} />
                )}
                {activeTab === 'project' && data?.projectList && (
                    <ProjectListView data={data.projectList} month={month} year={year} />
                )}
            </div>
        </div>
    )
}

/* =========================================================
 *  DAILY REPORT VIEW
 * ========================================================= */
function DailyReportView({ data, month, year }) {
    const stats      = data?.stats ?? {}
    const categories = data?.categories ?? []
    const chartData  = data?.chartData ?? []

    const barData = {
        labels: chartData.map(d => d.label),
        datasets: [{
            label: 'Total Reports',
            data: chartData.map(d => d.count),
            backgroundColor: '#3b82f6',
            borderRadius: 6,
            hoverBackgroundColor: '#2563eb',
        }],
    }

    const barOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#18181b', padding: 12, cornerRadius: 8,
                titleFont: { size: 13, family: 'inherit' },
                bodyFont: { size: 14, family: 'inherit', weight: 'bold' },
            },
        },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(0,0,0,0.05)' } },
            x: { grid: { display: false } },
        },
    }

    return (
        <div className="space-y-2">
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <StatCard label="Open" value={stats.open} color="red" />
                <StatCard label="On Progress" value={stats.on_progress} color="amber" />
                <StatCard label="Under Maint." value={stats.under_maintenance} color="blue" />
                <StatCard label="Closed" value={stats.closed} color="emerald" />
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div className="lg:col-span-2 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm overflow-hidden flex flex-col">
                    <div className="px-5 py-4 border-b border-zinc-200 dark:border-zinc-700 bg-blue-50 dark:bg-blue-900/20 flex items-center justify-between">
                        <h2 className="text-sm font-bold text-blue-800 dark:text-blue-300">
                            Reports by Week (Friday - Thursday)
                        </h2>
                        <span className="text-xs font-semibold bg-white dark:bg-zinc-800 text-blue-700 dark:text-blue-300 px-3 py-1 rounded-full border border-blue-100 dark:border-blue-800/50 shadow-sm">
                            Total: {stats.total ?? 0}
                        </span>
                    </div>
                    <div className="p-5 flex-1">
                        <div className="h-72 w-full">
                            <Bar data={barData} options={barOptions} />
                        </div>
                    </div>
                </div>

                <GaugeCard total={stats.total} closed={stats.closed} />
            </div>

            <div className="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm overflow-hidden">
                <div className="px-5 py-4 border-b border-zinc-200 dark:border-zinc-700 bg-blue-50 dark:bg-blue-900/20 flex justify-between items-center">
                    <h2 className="text-sm font-bold text-blue-800 dark:text-blue-300">Reports Breakdown by Category</h2>
                    <span className="text-xs font-semibold text-blue-700 dark:text-blue-300 bg-white dark:bg-zinc-800 px-2.5 py-1 rounded-md border border-blue-100 dark:border-blue-800/50 shadow-sm">
                        Bulan ke-{month} Tahun {year}
                    </span>
                </div>

                <div className="overflow-x-auto">
                    <table className="w-full text-sm min-w-[750px]">
                        <thead className="bg-zinc-50 dark:bg-zinc-800/40 border-b border-zinc-200 dark:border-zinc-700">
                            <tr>
                                <th className="px-5 py-3 text-left text-xs uppercase tracking-wider font-semibold text-zinc-500">Category</th>
                                <th className="px-4 py-3 text-center border-l border-zinc-200 dark:border-zinc-700/50">
                                    <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">Open</span>
                                </th>
                                <th className="px-4 py-3 text-center border-l border-zinc-200 dark:border-zinc-700/50">
                                    <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">On Progress</span>
                                </th>
                                <th className="px-4 py-3 text-center border-l border-zinc-200 dark:border-zinc-700/50">
                                    <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400">Under Maintenance</span>
                                </th>
                                <th className="px-4 py-3 text-center border-l border-zinc-200 dark:border-zinc-700/50">
                                    <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">Closed</span>
                                </th>
                                <th className="px-4 py-3 text-center border-l border-zinc-200 dark:border-zinc-700/50 text-xs uppercase tracking-wider font-semibold text-zinc-500">Total</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-zinc-100 dark:divide-zinc-800">
                            {categories.map((cat, idx) => (
                                <tr key={idx} className="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td className="px-5 py-4 font-semibold text-zinc-800 dark:text-zinc-200">{cat.name}</td>
                                    <td className="px-4 py-4 text-center font-medium text-red-600 dark:text-red-400 border-l border-zinc-100 dark:border-zinc-800/50">{cat.open}</td>
                                    <td className="px-4 py-4 text-center font-medium text-amber-600 dark:text-amber-400 border-l border-zinc-100 dark:border-zinc-800/50">{cat.on_progress}</td>
                                    <td className="px-4 py-4 text-center font-medium text-blue-600 dark:text-blue-400 border-l border-zinc-100 dark:border-zinc-800/50">{cat.under_maintenance}</td>
                                    <td className="px-4 py-4 text-center font-medium text-emerald-600 dark:text-emerald-400 border-l border-zinc-100 dark:border-zinc-800/50">{cat.closed}</td>
                                    <td className="px-4 py-4 text-center font-bold text-zinc-800 dark:text-white border-l border-zinc-100 dark:border-zinc-800/50">{cat.total}</td>
                                </tr>
                            ))}
                            {categories.length === 0 && (
                                <tr>
                                    <td colSpan="6" className="px-5 py-12 text-center text-sm text-zinc-400">
                                        No data available for this month
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    )
}

/* =========================================================
 *  FINDING ABNORMALITY VIEW
 * ========================================================= */
function FindingAbnormalityView({ data, month, year }) {
    const stats       = data?.stats ?? {}
    const processRows = data?.processRows ?? []
    const chartData   = data?.chartData ?? []
    const calendar    = data?.calendar ?? null

    const barData = {
        labels: chartData.map(d => d.label),
        datasets: [{
            label: 'Findings',
            data: chartData.map(d => d.count),
            backgroundColor: '#3b82f6',
            borderRadius: 6,
            hoverBackgroundColor: '#2563eb',
        }],
    }

    const barOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#18181b', padding: 12, cornerRadius: 8,
                titleFont: { size: 13, family: 'inherit' },
                bodyFont: { size: 14, family: 'inherit', weight: 'bold' },
            },
        },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(0,0,0,0.05)' } },
            x: { grid: { display: false } },
        },
    }

    const processBadge = (p) => {
        switch (p) {
            case 'Analysis':  return 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300'
            case 'Temporary': return 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300'
            case 'Done':      return 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300'
            default:          return 'bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300'
        }
    }

    return (
        <div className="space-y-2">
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <StatCard label="Open" value={stats.open} color="red" />
                <StatCard label="Closed" value={stats.closed} color="emerald" />
                <StatCard label="Overdue" value={stats.overdue} color="orange" />
                <StatCard label="Total Findings" value={stats.total} color="indigo" />
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div className="lg:col-span-2 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm overflow-hidden flex flex-col">
                    <div className="px-5 py-4 border-b border-zinc-200 dark:border-zinc-700 bg-blue-50 dark:bg-blue-900/20 flex items-center justify-between">
                        <h2 className="text-sm font-bold text-blue-800 dark:text-blue-300">
                            Findings by Week (Friday - Thursday)
                        </h2>
                        <span className="text-xs font-semibold bg-white dark:bg-zinc-800 text-blue-700 dark:text-blue-300 px-3 py-1 rounded-full border border-blue-100 dark:border-blue-800/50 shadow-sm">
                            Total: {stats.total ?? 0}
                        </span>
                    </div>
                    <div className="p-5 flex-1">
                        <div className="h-72 w-full">
                            <Bar data={barData} options={barOptions} />
                        </div>
                    </div>
                </div>

                <GaugeCard total={stats.total} closed={stats.closed} />
            </div>

            {/* NEW: Calendar heatmap */}
            {calendar && (
                <CalendarHeatmap calendar={calendar} type="finding" />
            )}

            <div className="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm overflow-hidden">
                <div className="px-5 py-4 border-b border-zinc-200 dark:border-zinc-700 bg-blue-50 dark:bg-blue-900/20 flex justify-between items-center">
                    <h2 className="text-sm font-bold text-blue-800 dark:text-blue-300">Findings Breakdown by Process</h2>
                    <span className="text-xs font-semibold text-blue-700 dark:text-blue-300 bg-white dark:bg-zinc-800 px-2.5 py-1 rounded-md border border-blue-100 dark:border-blue-800/50 shadow-sm">
                        Bulan ke-{month} Tahun {year}
                    </span>
                </div>

                <div className="overflow-x-auto">
                    <table className="w-full text-sm min-w-[750px]">
                        <thead className="bg-zinc-50 dark:bg-zinc-800/40 border-b border-zinc-200 dark:border-zinc-700">
                            <tr>
                                <th className="px-5 py-3 text-left text-xs uppercase tracking-wider font-semibold text-zinc-500">Process Status</th>
                                <th className="px-4 py-3 text-center border-l border-zinc-200 dark:border-zinc-700/50">
                                    <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">Open</span>
                                </th>
                                <th className="px-4 py-3 text-center border-l border-zinc-200 dark:border-zinc-700/50">
                                    <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">Closed</span>
                                </th>
                                <th className="px-4 py-3 text-center border-l border-zinc-200 dark:border-zinc-700/50">
                                    <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400">Overdue</span>
                                </th>
                                <th className="px-4 py-3 text-center border-l border-zinc-200 dark:border-zinc-700/50 text-xs uppercase tracking-wider font-semibold text-zinc-500">Total</th>
                                <th className="px-4 py-3 text-center border-l border-zinc-200 dark:border-zinc-700/50 text-xs uppercase tracking-wider font-semibold text-zinc-500">%</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-zinc-100 dark:divide-zinc-800">
                            {processRows.map((p, idx) => (
                                <tr key={idx} className="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td className="px-5 py-4">
                                        <span className={`inline-block px-2.5 py-1 rounded text-xs font-semibold ${processBadge(p.name)}`}>
                                            {p.name}
                                        </span>
                                    </td>
                                    <td className="px-4 py-4 text-center font-medium text-red-600 dark:text-red-400 border-l border-zinc-100 dark:border-zinc-800/50">{p.open}</td>
                                    <td className="px-4 py-4 text-center font-medium text-emerald-600 dark:text-emerald-400 border-l border-zinc-100 dark:border-zinc-800/50">{p.closed}</td>
                                    <td className="px-4 py-4 text-center font-medium text-orange-600 dark:text-orange-400 border-l border-zinc-100 dark:border-zinc-800/50">{p.overdue}</td>
                                    <td className="px-4 py-4 text-center font-bold text-zinc-800 dark:text-white border-l border-zinc-100 dark:border-zinc-800/50">{p.total}</td>
                                    <td className="px-4 py-4 text-center border-l border-zinc-100 dark:border-zinc-800/50">
                                        <div className="flex items-center justify-center gap-2">
                                            <div className="w-16 h-1.5 bg-zinc-200 dark:bg-zinc-700 rounded-full overflow-hidden">
                                                <div className="h-full bg-blue-500" style={{ width: `${p.percentage}%` }}></div>
                                            </div>
                                            <span className="text-xs font-semibold text-zinc-600 dark:text-zinc-400">{p.percentage}%</span>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                            {processRows.length === 0 && (
                                <tr>
                                    <td colSpan="6" className="px-5 py-12 text-center text-sm text-zinc-400">
                                        No data available for this month
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    )
}

/* =========================================================
 *  PROJECT LIST VIEW
 * ========================================================= */
function ProjectListView({ data, month, year }) {
    const stats       = data?.stats ?? {}
    const statusRows  = data?.statusRows ?? []
    const chartData   = data?.chartData ?? []
    const upcoming    = data?.upcoming ?? []
    const overdueList = data?.overdueList ?? []
    const calendar    = data?.calendar ?? null

    const barData = {
        labels: chartData.map(d => d.label),
        datasets: [
            {
                label: 'Created',
                data: chartData.map(d => d.count),
                backgroundColor: '#3b82f6',
                borderRadius: 6,
                hoverBackgroundColor: '#2563eb',
            },
            {
                label: 'Overdue',
                data: chartData.map(d => d.overdue),
                backgroundColor: '#ef4444',
                borderRadius: 6,
                hoverBackgroundColor: '#dc2626',
            },
        ],
    }

    const barOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                align: 'end',
                labels: {
                    boxWidth: 10, boxHeight: 10, usePointStyle: true,
                    pointStyle: 'circle', padding: 14,
                    font: { size: 11, family: 'inherit', weight: '600' },
                },
            },
            tooltip: {
                backgroundColor: '#18181b', padding: 12, cornerRadius: 8,
                titleFont: { size: 13, family: 'inherit' },
                bodyFont: { size: 13, family: 'inherit', weight: 'bold' },
            },
        },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(0,0,0,0.05)' } },
            x: { grid: { display: false } },
        },
    }

    const completionRate = stats.total > 0 ? Math.round((stats.closed / stats.total) * 100) : 0

    const statusBadge = (s) => {
        switch (s) {
            case 'Open':   return 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300'
            case 'Closed': return 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300'
            default:       return 'bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300'
        }
    }

    return (
        <div className="space-y-2">
            {/* STAT CARDS */}
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <StatCard label="Open" value={stats.open} color="red" />
                <StatCard label="Closed" value={stats.closed} color="emerald" />
                <StatCard label="Overdue" value={stats.overdue} color="orange" />
                <StatCard label="Due This Week" value={stats.due_this_week} color="indigo" />
            </div>

            {/* CHART + RING */}
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div className="lg:col-span-2 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm overflow-hidden flex flex-col">
                    <div className="px-5 py-4 border-b border-zinc-200 dark:border-zinc-700 bg-blue-50 dark:bg-blue-900/20 flex items-center justify-between">
                        <h2 className="text-sm font-bold text-blue-800 dark:text-blue-300">
                            Projects by Week (Created vs Overdue)
                        </h2>
                        <span className="text-xs font-semibold bg-white dark:bg-zinc-800 text-blue-700 dark:text-blue-300 px-3 py-1 rounded-full border border-blue-100 dark:border-blue-800/50 shadow-sm">
                            Total: {stats.total ?? 0}
                        </span>
                    </div>
                    <div className="p-5 flex-1">
                        <div className="h-72 w-full">
                            <Bar data={barData} options={barOptions} />
                        </div>
                    </div>
                </div>

                <ProjectCompletionRing
                    total={stats.total}
                    closed={stats.closed}
                    open={stats.open}
                    overdue={stats.overdue}
                    rate={completionRate}
                />
            </div>

            {/* NEW: Calendar heatmap */}
            {calendar && (
                <CalendarHeatmap calendar={calendar} type="project" />
            )}

            {/* TABLE + DUE ALERTS */}
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-4 items-start">
                <div className="lg:col-span-2 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm overflow-hidden">
                    <div className="px-5 py-4 border-b border-zinc-200 dark:border-zinc-700 bg-blue-50 dark:bg-blue-900/20 flex justify-between items-center">
                        <h2 className="text-sm font-bold text-blue-800 dark:text-blue-300">Projects Breakdown by Status</h2>
                        <span className="text-xs font-semibold text-blue-700 dark:text-blue-300 bg-white dark:bg-zinc-800 px-2.5 py-1 rounded-md border border-blue-100 dark:border-blue-800/50 shadow-sm">
                            Bulan ke-{month} Tahun {year}
                        </span>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-full text-sm min-w-[600px]">
                            <thead className="bg-zinc-50 dark:bg-zinc-800/40 border-b border-zinc-200 dark:border-zinc-700">
                                <tr>
                                    <th className="px-5 py-3 text-left text-xs uppercase tracking-wider font-semibold text-zinc-500">Status</th>
                                    <th className="px-4 py-3 text-center border-l border-zinc-200 dark:border-zinc-700/50">
                                        <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">Overdue</span>
                                    </th>
                                    <th className="px-4 py-3 text-center border-l border-zinc-200 dark:border-zinc-700/50">
                                        <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400">Due This Week</span>
                                    </th>
                                    <th className="px-4 py-3 text-center border-l border-zinc-200 dark:border-zinc-700/50 text-xs uppercase tracking-wider font-semibold text-zinc-500">Total</th>
                                    <th className="px-4 py-3 text-center border-l border-zinc-200 dark:border-zinc-700/50 text-xs uppercase tracking-wider font-semibold text-zinc-500">%</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-zinc-100 dark:divide-zinc-800">
                                {statusRows.map((s, idx) => (
                                    <tr key={idx} className="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                        <td className="px-5 py-4">
                                            <span className={`inline-block px-2.5 py-1 rounded text-xs font-semibold ${statusBadge(s.name)}`}>
                                                {s.name}
                                            </span>
                                        </td>
                                        <td className="px-4 py-4 text-center font-medium text-orange-600 dark:text-orange-400 border-l border-zinc-100 dark:border-zinc-800/50">{s.overdue}</td>
                                        <td className="px-4 py-4 text-center font-medium text-indigo-600 dark:text-indigo-400 border-l border-zinc-100 dark:border-zinc-800/50">{s.due_this_week}</td>
                                        <td className="px-4 py-4 text-center font-bold text-zinc-800 dark:text-white border-l border-zinc-100 dark:border-zinc-800/50">{s.total}</td>
                                        <td className="px-4 py-4 text-center border-l border-zinc-100 dark:border-zinc-800/50">
                                            <div className="flex items-center justify-center gap-2">
                                                <div className="w-16 h-1.5 bg-zinc-200 dark:bg-zinc-700 rounded-full overflow-hidden">
                                                    <div className="h-full bg-blue-500" style={{ width: `${s.percentage}%` }}></div>
                                                </div>
                                                <span className="text-xs font-semibold text-zinc-600 dark:text-zinc-400">{s.percentage}%</span>
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                                {statusRows.length === 0 && (
                                    <tr>
                                        <td colSpan="5" className="px-5 py-12 text-center text-sm text-zinc-400">
                                            No data available for this month
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>

                <div className="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm overflow-hidden flex flex-col">
                    <div className="px-5 py-4 border-b border-zinc-200 dark:border-zinc-700 bg-blue-50 dark:bg-blue-900/20">
                        <h2 className="text-sm font-bold text-blue-800 dark:text-blue-300">Due Alerts</h2>
                    </div>

                    <div className="p-4 space-y-4">
                        {/* Overdue */}
                        <div>
                            <div className="flex items-center justify-between mb-2">
                                <h3 className="text-xs font-bold uppercase tracking-wider text-red-600 dark:text-red-400 flex items-center gap-1.5">
                                    <span className="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                                    Overdue ({overdueList.length})
                                </h3>
                            </div>
                            {overdueList.length === 0 ? (
                                <p className="text-xs text-zinc-400 italic">No overdue projects 🎉</p>
                            ) : (
                                <ul
                                    className={`space-y-1.5 pr-1 ${
                                        overdueList.length > 3
                                            ? 'max-h-[168px] overflow-y-auto scrollbar-thin scrollbar-thumb-red-200 dark:scrollbar-thumb-red-900/50 scrollbar-track-transparent'
                                            : ''
                                    }`}
                                >
                                    {overdueList.map(p => (
                                        <li key={p.id} className="text-xs bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-900/40 rounded-lg px-3 py-2">
                                            <p className="font-medium text-zinc-800 dark:text-zinc-100 line-clamp-1">{p.desc || '(no description)'}</p>
                                            <p className="text-[10px] text-red-600 dark:text-red-400 font-semibold mt-0.5">
                                                {p.due_date_display} · {p.days_overdue} hari lewat
                                            </p>
                                        </li>
                                    ))}
                                </ul>
                            )}
                        </div>

                        {/* Upcoming */}
                        <div className="pt-3 border-t border-zinc-100 dark:border-zinc-800">
                            <div className="flex items-center justify-between mb-2">
                                <h3 className="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 flex items-center gap-1.5">
                                    <span className="w-2 h-2 rounded-full bg-indigo-500"></span>
                                    Upcoming ({upcoming.length})
                                </h3>
                            </div>
                            {upcoming.length === 0 ? (
                                <p className="text-xs text-zinc-400 italic">No upcoming due dates</p>
                            ) : (
                                <ul
                                    className={`space-y-1.5 pr-1 ${
                                        upcoming.length > 3
                                            ? 'max-h-[168px] overflow-y-auto scrollbar-thin scrollbar-thumb-indigo-200 dark:scrollbar-thumb-indigo-900/50 scrollbar-track-transparent'
                                            : ''
                                    }`}
                                >
                                    {upcoming.map(p => (
                                        <li key={p.id} className="text-xs bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-100 dark:border-indigo-900/40 rounded-lg px-3 py-2">
                                            <p className="font-medium text-zinc-800 dark:text-zinc-100 line-clamp-1">{p.desc || '(no description)'}</p>
                                            <p className="text-[10px] text-indigo-600 dark:text-indigo-400 font-semibold mt-0.5">
                                                {p.due_date_display} · {p.days_left === 0 ? 'hari ini' : `${p.days_left} hari lagi`}
                                            </p>
                                        </li>
                                    ))}
                                </ul>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    )
}

/* =========================================================
 *  SHARED: STAT CARD / GAUGE / PROJECT RING
 * ========================================================= */
const COLOR_MAP = {
    red:     'from-red-500 to-red-700 text-red-100',
    amber:   'from-amber-400 to-amber-600 text-amber-100',
    blue:    'from-blue-500 to-blue-700 text-blue-100',
    emerald: 'from-emerald-500 to-emerald-700 text-emerald-100',
    orange:  'from-orange-500 to-orange-700 text-orange-100',
    indigo:  'from-indigo-500 to-indigo-700 text-indigo-100',
}

function StatCard({ label, value, color }) {
    const cls = COLOR_MAP[color] ?? COLOR_MAP.blue
    const [, , textCls] = cls.split(' ')
    return (
        <div className={`bg-gradient-to-br ${cls} text-white rounded-xl p-5 shadow-md flex flex-col justify-between relative overflow-hidden`}>
            <span className={`text-sm font-bold tracking-wider uppercase ${textCls} z-10`}>{label}</span>
            <span className="text-4xl font-extrabold mt-2 z-10">{value ?? 0}</span>
        </div>
    )
}

function GaugeCard({ total = 0, closed = 0 }) {
    const completionRate = total > 0 ? Math.round((closed / total) * 100) : 0
    const unfinished     = (total ?? 0) - (closed ?? 0)

    const GAUGE_START = 180
    const GAUGE_END   = 0
    const GAUGE_RANGE = GAUGE_START - GAUGE_END

    const percentToAngle = (pct) => GAUGE_START - (pct / 100) * GAUGE_RANGE

    const polarToCartesian = (cx, cy, r, angleDeg) => {
        const angleRad = (angleDeg * Math.PI) / 180
        return { x: cx + r * Math.cos(angleRad), y: cy - r * Math.sin(angleRad) }
    }

    const describeArc = (cx, cy, r, startAngle, endAngle) => {
        const start = polarToCartesian(cx, cy, r, startAngle)
        const end   = polarToCartesian(cx, cy, r, endAngle)
        const largeArcFlag = Math.abs(endAngle - startAngle) > 180 ? 1 : 0
        return `M ${start.x} ${start.y} A ${r} ${r} 0 ${largeArcFlag} 1 ${end.x} ${end.y}`
    }

    const [animatedRate, setAnimatedRate] = useState(0)

    useEffect(() => {
        let raf
        const duration = 1200
        const startTime = performance.now()
        const animate = (now) => {
            const progress = Math.min((now - startTime) / duration, 1)
            const easeOut  = 1 - Math.pow(1 - progress, 3)
            setAnimatedRate(Math.round(completionRate * easeOut))
            if (progress < 1) raf = requestAnimationFrame(animate)
        }
        raf = requestAnimationFrame(animate)
        return () => cancelAnimationFrame(raf)
    }, [completionRate])

    const GAUGE_SIZE = 220
    const CENTER     = GAUGE_SIZE / 2
    const RADIUS     = 80
    const STROKE     = 18

    const zones = [
        { from: 0,  to: 50,  color: '#ef4444' },
        { from: 50, to: 80,  color: '#f59e0b' },
        { from: 80, to: 100, color: '#10b981' },
    ]

    const colorForRate = (r) => r >= 80 ? '#10b981' : r >= 50 ? '#f59e0b' : '#ef4444'

    const needleAngle     = percentToAngle(animatedRate)
    const needleLength    = RADIUS - 12
    const needleTip       = polarToCartesian(CENTER, CENTER, needleLength, needleAngle)
    const needleBaseLeft  = polarToCartesian(CENTER, CENTER, 10, needleAngle + 90)
    const needleBaseRight = polarToCartesian(CENTER, CENTER, 10, needleAngle - 90)

    return (
        <div className="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm overflow-hidden flex flex-col">
            <div className="px-5 py-4 border-b border-zinc-200 dark:border-zinc-700 bg-blue-50 dark:bg-blue-900/20">
                <h2 className="text-sm font-bold text-blue-800 dark:text-blue-300">Completion Rate</h2>
            </div>

            <div className="p-5 flex-1 flex flex-col items-center justify-center">
                <div className="relative w-full max-w-[260px]">
                    <svg viewBox={`0 0 ${GAUGE_SIZE} ${GAUGE_SIZE / 2 + 20}`} className="w-full">
                        {zones.map((zone, i) => (
                            <path
                                key={i}
                                d={describeArc(CENTER, CENTER, RADIUS, percentToAngle(zone.from), percentToAngle(zone.to))}
                                fill="none"
                                stroke={zone.color}
                                strokeWidth={STROKE}
                                strokeLinecap="butt"
                                opacity={0.18}
                            />
                        ))}

                        <path
                            d={describeArc(CENTER, CENTER, RADIUS, percentToAngle(0), percentToAngle(animatedRate))}
                            fill="none"
                            stroke={colorForRate(animatedRate)}
                            strokeWidth={STROKE}
                            strokeLinecap="round"
                        />

                        {[0, 25, 50, 75, 100].map((tick) => {
                            const angle    = percentToAngle(tick)
                            const p1       = polarToCartesian(CENTER, CENTER, RADIUS - STROKE / 2 - 2, angle)
                            const p2       = polarToCartesian(CENTER, CENTER, RADIUS - STROKE / 2 - 10, angle)
                            const labelPos = polarToCartesian(CENTER, CENTER, RADIUS - STROKE / 2 - 22, angle)
                            return (
                                <g key={tick}>
                                    <line x1={p1.x} y1={p1.y} x2={p2.x} y2={p2.y}
                                        stroke="currentColor" className="text-zinc-400 dark:text-zinc-500" strokeWidth="2" />
                                    <text x={labelPos.x} y={labelPos.y}
                                        textAnchor="middle" dominantBaseline="middle"
                                        className="fill-zinc-400 dark:fill-zinc-500" fontSize="8" fontWeight="600">
                                        {tick}
                                    </text>
                                </g>
                            )
                        })}

                        <g>
                            <polygon
                                points={`${needleBaseLeft.x},${needleBaseLeft.y} ${needleTip.x},${needleTip.y} ${needleBaseRight.x},${needleBaseRight.y}`}
                                fill="#000" opacity="0.08" transform="translate(1, 1)" />
                            <polygon
                                points={`${needleBaseLeft.x},${needleBaseLeft.y} ${needleTip.x},${needleTip.y} ${needleBaseRight.x},${needleBaseRight.y}`}
                                fill={colorForRate(animatedRate)} />
                            <circle cx={CENTER} cy={CENTER} r="12" fill="#18181b" />
                            <circle cx={CENTER} cy={CENTER} r="6" fill="#ffffff" />
                        </g>
                    </svg>

                    <div className="text-center -mt-2">
                        <span className="text-4xl font-extrabold text-zinc-800 dark:text-white">{animatedRate}%</span>
                    </div>
                </div>

                <div className="flex items-center justify-center gap-5 mt-4 w-full">
                    <div className="flex items-center gap-1.5">
                        <span className="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span className="text-[11px] font-medium text-zinc-600 dark:text-zinc-400">Closed ({closed ?? 0})</span>
                    </div>
                    <div className="flex items-center gap-1.5">
                        <span className="w-2.5 h-2.5 rounded-full bg-zinc-300 dark:bg-zinc-700"></span>
                        <span className="text-[11px] font-medium text-zinc-600 dark:text-zinc-400">Unfinished ({unfinished})</span>
                    </div>
                </div>
            </div>
        </div>
    )
}

function ProjectCompletionRing({ total = 0, closed = 0, open = 0, overdue = 0, rate = 0 }) {
    const [animatedRate, setAnimatedRate] = useState(0)

    useEffect(() => {
        let raf
        const duration = 1200
        const startTime = performance.now()
        const animate = (now) => {
            const progress = Math.min((now - startTime) / duration, 1)
            const easeOut  = 1 - Math.pow(1 - progress, 3)
            setAnimatedRate(Math.round(rate * easeOut))
            if (progress < 1) raf = requestAnimationFrame(animate)
        }
        raf = requestAnimationFrame(animate)
        return () => cancelAnimationFrame(raf)
    }, [rate])

    const SIZE   = 200
    const CENTER = SIZE / 2
    const RADIUS = 72
    const STROKE = 20
    const CIRC   = 2 * Math.PI * RADIUS
    const dash   = (animatedRate / 100) * CIRC
    const color  = animatedRate >= 80 ? '#10b981' : animatedRate >= 50 ? '#f59e0b' : '#ef4444'

    return (
        <div className="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm overflow-hidden flex flex-col">
            <div className="px-5 py-4 border-b border-zinc-200 dark:border-zinc-700 bg-blue-50 dark:bg-blue-900/20">
                <h2 className="text-sm font-bold text-blue-800 dark:text-blue-300">Completion Progress</h2>
            </div>

            <div className="p-5 flex-1 flex flex-col items-center justify-center">
                <div className="relative" style={{ width: SIZE, height: SIZE }}>
                    <svg width={SIZE} height={SIZE} className="-rotate-90">
                        <circle cx={CENTER} cy={CENTER} r={RADIUS}
                            fill="none" stroke="currentColor"
                            className="text-zinc-100 dark:text-zinc-800"
                            strokeWidth={STROKE} />
                        <circle cx={CENTER} cy={CENTER} r={RADIUS}
                            fill="none" stroke={color}
                            strokeWidth={STROKE}
                            strokeLinecap="round"
                            strokeDasharray={`${dash} ${CIRC}`}
                            style={{ transition: 'stroke-dasharray 0.4s ease' }} />
                    </svg>
                    <div className="absolute inset-0 flex flex-col items-center justify-center">
                        <span className="text-4xl font-extrabold text-zinc-800 dark:text-white">{animatedRate}%</span>
                        <span className="text-[11px] font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Completed</span>
                    </div>
                </div>

                <div className="grid grid-cols-3 gap-2 w-full mt-5">
                    <div className="text-center rounded-lg bg-emerald-50 dark:bg-emerald-900/20 py-2">
                        <p className="text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Closed</p>
                        <p className="text-lg font-extrabold text-emerald-600 dark:text-emerald-400">{closed}</p>
                    </div>
                    <div className="text-center rounded-lg bg-red-50 dark:bg-red-900/20 py-2">
                        <p className="text-[10px] font-bold uppercase tracking-wider text-red-700 dark:text-red-400">Open</p>
                        <p className="text-lg font-extrabold text-red-600 dark:text-red-400">{open}</p>
                    </div>
                    <div className="text-center rounded-lg bg-orange-50 dark:bg-orange-900/20 py-2">
                        <p className="text-[10px] font-bold uppercase tracking-wider text-orange-700 dark:text-orange-400">Overdue</p>
                        <p className="text-lg font-extrabold text-orange-600 dark:text-orange-400">{overdue}</p>
                    </div>
                </div>
            </div>
        </div>
    )
}