import { Head } from '@inertiajs/react';

export default function SimpleTest() {
    return (
        <>
            <Head title="Simple Test" />
            <div style={{
                padding: '50px',
                textAlign: 'center',
                fontFamily: 'Arial, sans-serif'
            }}>
                <h1 style={{ color: '#333', marginBottom: '20px' }}>
                    ✓ React is Working!
                </h1>
                <p style={{ color: '#666', fontSize: '18px' }}>
                    If you can see this page, Inertia + React is configured correctly.
                </p>
                <div style={{
                    marginTop: '30px',
                    padding: '20px',
                    background: '#f0f0f0',
                    borderRadius: '8px'
                }}>
                    <p><strong>Next step:</strong> Check browser console (F12) for any errors</p>
                </div>
            </div>
        </>
    );
}
