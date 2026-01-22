import { Head, Link } from '@inertiajs/react';

export default function DashboardSimple({ stats }) {
    console.log('DashboardSimple Loaded', stats);
    
    return (
        <>
            <Head title="Dashboard Debug" />

            <div style={{ padding: '50px', fontFamily: 'Arial, sans-serif', backgroundColor: '#ffffff', minHeight: '100vh', color: '#000000' }}>
                <h1 style={{ marginBottom: '30px', color: 'red' }}>Dashboard Debug Mode</h1>
                
                <p>If you can see this text, the page is rendering correctly.</p>
                
                <div style={{ margin: '20px 0', padding: '15px', background: '#eee' }}>
                    <strong>Stats Data:</strong>
                    <pre>{JSON.stringify(stats, null, 2)}</pre>
                </div>

                <div style={{ display: 'grid', gridTemplateColumns: 'repeat(3, 1fr)', gap: '20px', marginBottom: '30px' }}>
                    <div style={{ padding: '20px', background: '#f0f9ff', borderRadius: '8px' }}>
                        <h3>Portfolio</h3>
                        <p style={{ fontSize: '32px', fontWeight: 'bold' }}>{stats?.total_portfolio ?? 'N/A'}</p>
                    </div>

                    <div style={{ padding: '20px', background: '#f0fdf4', borderRadius: '8px' }}>
                        <h3>Blog</h3>
                        <p style={{ fontSize: '32px', fontWeight: 'bold' }}>{stats?.total_blog ?? 'N/A'}</p>
                    </div>

                    <div style={{ padding: '20px', background: '#fef3c7', borderRadius: '8px' }}>
                        <h3>Services</h3>
                        <p style={{ fontSize: '32px', fontWeight: 'bold' }}>{stats?.total_service ?? 'N/A'}</p>
                    </div>
                </div>

                <div style={{ marginTop: '30px' }}>
                    <Link href="/" style={{ marginRight: '10px', padding: '10px 20px', background: '#3b82f6', color: 'white', textDecoration: 'none', borderRadius: '5px', display: 'inline-block' }}>
                        Home
                    </Link>
                </div>
            </div>
        </>
    );
}
