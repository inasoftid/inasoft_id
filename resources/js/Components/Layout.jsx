import { Link } from '@inertiajs/react';
import { useEffect } from 'react';

export default function Layout({ children }) {
    useEffect(() => {
        // Initialize AOS
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 1000,
                once: true,
            });
        }

        // FAQ Accordion
        const handleFaqClick = (e) => {
            if (e.target.closest('.faq-question')) {
                const faqItem = e.target.closest('.faq-item');
                if (faqItem) {
                    faqItem.classList.toggle('active');
                }
            }
        };

        document.addEventListener('click', handleFaqClick);

        return () => {
            document.removeEventListener('click', handleFaqClick);
        };
    }, []);

    return (
        <>
            {children}
        </>
    );
}
