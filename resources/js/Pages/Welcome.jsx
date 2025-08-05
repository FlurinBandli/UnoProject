import { Link, Head } from '@inertiajs/react';
import { useState } from 'react';
import JoinGameModal from '@/Components/JoinGameModal';
import CreateLobbyModal from '@/Components/CreateLobbyModal';
import CreateLobbyButton from '@/Components/CreateLobbyButton';

export default function Welcome(props) {
    const [showCreate, setShowCreate] = useState(false);
    const [showJoin, setShowJoin] = useState(false);

    return (
        <>
            <Head title="Welcome" />
            <div className="relative flex flex-col items-center justify-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">

                <div className="absolute top-6 right-6 text-right">
                    {props.auth.user ? (
                        <>
                            <Link
                                href={route('dashboard')}
                                className="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                            >
                                Dashboard
                            </Link>
                            <button
                                onClick={() => setShowJoin(true)}
                                className="ml-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                            >
                                Lobby beitreten
                            </button>
                        </>
                    ) : (
                        <>
                            <Link
                                href={route('login')}
                                className="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                            >
                                Log in
                            </Link>

                            <Link
                                href={route('register')}
                                className="ml-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                            >
                                Register
                            </Link>
                            <button
                                onClick={() => setShowJoin(true)}
                                className="ml-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                            >
                                Lobby beitreten
                            </button>
                        </>
                    )}
                </div>

                {/* Button für CreateLobby */}
                {props.auth.user && (
                    <div className='mt-12'>
                        <CreateLobbyButton onClick={() => setShowCreate(true)} />
                    </div>
                )}

                {/* Modals */}
                <JoinGameModal isOpen={showJoin} onClose={() => setShowJoin(false)} />
                <CreateLobbyModal isOpen={showCreate} onClose={() => setShowCreate(false)} />
            </div>

            {/* Background */}
            <style>{`
                .bg-dots-darker {
                    background-image: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(0,0,0,0.07)'/%3E%3C/svg%3E");
                }
                @media (prefers-color-scheme: dark) {
                    .dark\\:bg-dots-lighter {
                        background-image: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(255,255,255,0.07)'/%3E%3C/svg%3E");
                    }
                }
            `}</style>
        </>
    );
}
