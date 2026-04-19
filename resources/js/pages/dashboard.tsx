import { useForm } from '@inertiajs/react';
// (Keep your other existing imports up here)

export default function Dashboard() {
    // 1. Initialize the form with a dummy plan_id 
    // In reality, you would map through actual plans passed from the controller!
    const { post, processing } = useForm({
        plan_id: 1, 
    });

    // 2. Prevent the page from refreshing and submit the data!
    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        post('/subscribe');
    };

    return (
        <div className="p-10">
            <h1 className="text-2xl font-bold mb-4">Welcome to your Dashboard!</h1>
            
            <form onSubmit={submit}>
                <button 
                    type="submit" 
                    disabled={processing}
                    className="bg-blue-600 hover:bg-blue-500 text-white rounded px-4 py-2"
                >
                    {processing ? 'Processing Payment...' : 'Upgrade to Pro Plan'}
                </button>
            </form>
        </div>
    );
}
