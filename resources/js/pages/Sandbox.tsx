import React from 'react';
import { Head, useForm, router } from '@inertiajs/react';
import { 
    Activity, Clock, CreditCard, Box, Save, LayoutGrid, RotateCcw,
    CheckCircle2, AlertCircle, Rocket
} from 'lucide-react';

export default function Sandbox({ user, activeSubscription, invoices, usageTotal, plans }) {
    
    // Inertia form helpers
    const { post: postForm } = useForm();

    const ActionButton = ({ label, icon: Icon, onClick, destructive = false, secondary = false, className = '' }) => {
        let baseClass = "w-full rounded text-sm font-medium px-4 py-3 flex items-center gap-3 transition-all ";
        if (destructive) {
            baseClass += "bg-red-900/40 text-red-400 border border-red-900/50 hover:bg-red-900/60 ";
        } else if (secondary) {
            baseClass += "bg-slate-800 text-slate-300 hover:bg-slate-700 ";
        } else {
            baseClass += "bg-slate-700/50 text-slate-200 border border-slate-700 hover:bg-slate-700 ";
        }
        
        return (
            <button onClick={onClick} className={baseClass + className}>
                {Icon && <Icon size={16} />}
                {label}
            </button>
        );
    };

    const Card = ({ title, icon: Icon, children }) => (
        <div className="bg-slate-800/40 border border-slate-700/50 rounded-lg p-5 mb-4">
            <h3 className="text-xs font-bold text-slate-400 mb-4 flex items-center gap-2 uppercase tracking-wider">
                {Icon && <Icon size={14} className="text-cyan-400" />} {title}
            </h3>
            {children}
        </div>
    );

    return (
        <div className="min-h-screen bg-[#0f172a] text-slate-200 font-sans">
            <Head title="Sandbox Console" />
            
            {/* Navbar */}
            <header className="flex items-center px-6 py-4 border-b border-slate-800 bg-[#0b1120]">
                <div className="flex items-center gap-2 mr-10">
                    <Activity className="text-cyan-400" />
                    <span className="font-bold text-lg tracking-wider text-cyan-400">COMMAND CONSOLE</span>
                </div>
                <nav className="flex gap-6 text-sm font-medium">
                    <a href="/dashboard" className="text-slate-400 hover:text-slate-200">Dashboard</a>
                    <a href="#" className="text-white border-b-2 border-cyan-400 pb-1">Sandbox</a>
                </nav>
                <div className="ml-auto text-sm text-slate-400 flex items-center gap-2">
                    <div className="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center">
                        {user.name.charAt(0)}
                    </div>
                </div>
            </header>

            {/* Main Area */}
            <div className="max-w-7xl mx-auto py-8 px-4 grid grid-cols-12 gap-6">
                
                {/* MIDDLE COLUMN: Controls */}
                <div className="col-span-12 lg:col-span-7 space-y-4">
                    
                    <Card title="Subscription Lifecycle" icon={RotateCcw}>
                        <div className="space-y-3 max-w-sm">
                            <ActionButton 
                                label="Subscribe to Pro Plan (No Trial)" 
                                onClick={() => router.post('/sandbox/subscribe', { plan_slug: 'pro_monthly' })}
                            />
                            <ActionButton 
                                label="Subscribe to Enterprise Plan (14-Day Trial)" 
                                onClick={() => router.post('/sandbox/subscribe', { plan_slug: 'enterprise' })}
                            />
                            <div className="pt-2">
                                <ActionButton 
                                    label="Cancel Subscription Manually" 
                                    destructive 
                                    icon={AlertCircle}
                                    onClick={() => router.post('/sandbox/cancel')}
                                />
                            </div>
                        </div>
                    </Card>

                    <Card title="Time Travel & Background Jobs" icon={Clock}>
                        <div className="grid grid-cols-2 gap-4">
                            <div className="bg-slate-800/80 p-4 rounded border-l-2 border-cyan-500 cursor-pointer hover:bg-slate-700 transition" onClick={() => router.post('/sandbox/fast-forward')}>
                                <p className="text-xs text-cyan-400 font-bold mb-1">FAST-FORWARD</p>
                                <p className="text-sm">Set ends_at to yesterday</p>
                                <div className="mt-3 flex justify-end text-slate-400">→</div>
                            </div>
                            <div className="bg-slate-800/80 p-4 rounded border-l-2 border-emerald-500 cursor-pointer hover:bg-slate-700 transition" onClick={() => router.post('/sandbox/run-cron')}>
                                <p className="text-xs text-emerald-400 font-bold mb-1">RUN CRON</p>
                                <p className="text-sm text-slate-300">ProcessBillingCyclesJob</p>
                                <div className="mt-3 flex justify-end text-slate-400">▶</div>
                            </div>
                        </div>
                    </Card>

                    <Card title="Payment Outcomes & Events" icon={CreditCard}>
                        <div className="grid grid-cols-2 gap-4 mb-4">
                            <button onClick={() => router.post('/sandbox/payment-success')} className="bg-emerald-900/30 text-emerald-400 border border-emerald-900 hover:bg-emerald-900/50 flex items-center justify-center gap-2 py-3 rounded text-sm font-medium transition">
                                <CheckCircle2 size={16} /> Simulate Payment Success
                            </button>
                            <button onClick={() => router.post('/sandbox/payment-failure')} className="bg-red-900/30 text-red-400 border border-red-900 hover:bg-red-900/50 flex items-center justify-center gap-2 py-3 rounded text-sm font-medium transition">
                                <AlertCircle size={16} /> Simulate Payment Failure
                            </button>
                        </div>
                        <button onClick={() => router.post('/sandbox/3-strike-nuke')} className="w-full bg-red-700 text-white hover:bg-red-600 flex items-center justify-between px-6 py-4 rounded font-bold transition">
                            <div className="flex items-center gap-3">
                                <Rocket size={20} />
                                THE 3-STRIKE NUKE
                            </div>
                            <span className="text-xs bg-red-900/50 px-2 py-1 rounded">SIMULATE CHURN</span>
                        </button>
                    </Card>

                    <Card title="Usage & Metering" icon={Box}>
                        <div className="flex items-center justify-between mb-6 bg-slate-900 p-4 rounded">
                            <span className="text-sm font-bold text-slate-400">CURRENT API CALLS USED</span>
                            <span className="text-3xl font-bold text-cyan-400">{usageTotal.toLocaleString()}</span>
                        </div>
                        <div className="flex gap-4">
                            <button onClick={() => router.post('/sandbox/add-usage', { quantity: 1 })} className="bg-cyan-900/30 text-cyan-400 border border-cyan-900 px-6 py-2 rounded text-sm hover:bg-cyan-900/50 font-bold transition">+ +1 API Call</button>
                            <button onClick={() => router.post('/sandbox/add-usage', { quantity: 5 })} className="bg-slate-800 text-cyan-500 hover:bg-slate-700 px-6 py-2 rounded text-sm transition font-bold">⊞ +5 API Calls</button>
                        </div>
                    </Card>

                </div>

                {/* RIGHT COLUMN: Data Readout */}
                <div className="col-span-12 lg:col-span-5 space-y-4">
                    
                    <div className="bg-[#121c33] border border-slate-700/60 rounded-lg p-6">
                        <div className="flex justify-between items-start mb-6">
                            <div>
                                <p className="text-xs text-cyan-500 font-bold tracking-widest mb-1">ACTIVE ENTITY</p>
                                <h2 className="text-2xl font-bold text-white">{user.name.toLowerCase().replace(' ', '_')}</h2>
                            </div>
                            {activeSubscription ? (
                                <span className={`px-2 py-1 text-xs font-bold rounded ${activeSubscription.status === 'active' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-red-500/20 text-red-400'}`}>
                                    {activeSubscription.status.toUpperCase()}
                                </span>
                            ) : (
                                <span className="px-2 py-1 text-xs font-bold rounded bg-slate-700 text-slate-300">NONE</span>
                            )}
                        </div>

                        <div className="grid grid-cols-2 gap-4 pb-6 border-b border-slate-700/50">
                            <div>
                                <p className="text-xs text-slate-400 font-bold mb-1">STATUS</p>
                                <p className="text-sm font-medium text-emerald-400">
                                    • {activeSubscription ? activeSubscription.plan.name : 'No Active Plan'}
                                </p>
                            </div>
                            <div>
                                <p className="text-xs text-slate-400 font-bold mb-1">USAGE RECORDS</p>
                                <p className="text-sm text-slate-200">{usageTotal} Units</p>
                            </div>
                        </div>

                        <div className="pt-6">
                            <p className="text-xs text-slate-400 font-bold mb-2">ENDS AT (NEXT BILLING CYCLE)</p>
                            <div className="bg-slate-900 text-slate-300 px-4 py-3 rounded text-sm font-mono">
                                {activeSubscription && activeSubscription.ends_at ? new Date(activeSubscription.ends_at).toLocaleString() + ' UTC' : 'N/A'}
                            </div>
                        </div>

                        <div className="mt-8 flex justify-between items-center text-xs text-slate-500">
                            <span>Last fetched from DB</span>
                            <span>Just now</span>
                        </div>
                    </div>

                    <div className="bg-[#121c33] border border-slate-700/60 rounded-lg p-6">
                        <div className="flex justify-between items-center mb-6">
                            <h3 className="text-sm font-bold tracking-wider">RECENT INVOICES</h3>
                            <a href="#" className="text-xs text-cyan-400 font-bold">VIEW ALL</a>
                        </div>
                        
                        <div className="space-y-4">
                            <div className="flex justify-between text-xs font-bold text-slate-400 border-b border-slate-700/50 pb-2">
                                <div className="w-1/3">DATE</div>
                                <div className="w-1/3">AMOUNT</div>
                                <div className="w-1/3 text-right">STATUS</div>
                            </div>
                            
                            {invoices.length === 0 ? (
                                <div className="text-sm text-slate-500 py-4 text-center">No invoices yet</div>
                            ) : (
                                invoices.map((invoice, i) => (
                                    <div key={i} className="flex justify-between items-center text-sm">
                                        <div className="w-1/3 text-slate-300">{new Date(invoice.billing_date).toLocaleDateString()}</div>
                                        <div className="w-1/3 text-slate-300">${(invoice.amount / 100).toFixed(2)}</div>
                                        <div className="w-1/3 text-right">
                                            <span className={`text-[10px] uppercase font-bold px-2 py-1 rounded ${invoice.status === 'paid' ? 'bg-emerald-900/40 text-emerald-500' : 'bg-red-900/40 text-red-500'}`}>
                                                {invoice.status}
                                            </span>
                                        </div>
                                    </div>
                                ))
                            )}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    );
}
