import { Head } from '@inertiajs/react';

export default function TestPage() {
    return (
        <>
            <Head title="Test Page" />
            <div style={{ padding: '50px', textAlign: 'center' }}>
                <h1>Inertia React is Working!</h1>
                <p>If you see this, Inertia + React is configured correctly.</p>
            </div>
        </>
    );
}
