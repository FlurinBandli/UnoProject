import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';
import React, { useEffect, useState } from 'react';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Receive the 'game' prop in addition to 'auth'
export default function Lobby({ auth, game: initialGame }) {
    const [game, setGame] = useState(initialGame);

    useEffect(() => {
        // Initialize Echo only if game data is available
        if (!game || !game.game_code) {
            return;
        }

        const echo = new Echo({
            broadcaster: 'reverb',
            key: import.meta.env.VITE_REVERB_APP_KEY,
            wsHost: import.meta.env.VITE_REVERB_HOST,
            wsPort: import.meta.env.VITE_REVERB_PORT,
            wssPort: import.meta.env.VITE_REVERB_PORT,
            forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
            enabledTransports: ['ws', 'wss'],
        });

        // Listen for the 'user-joined' event on the specific lobby channel
        echo.channel(`lobby.${game.game_code}`)
            .listen('.user-joined', (e) => {
                console.log('User joined event received:', e);
                setGame(e.game);
            });

        return () => {
            echo.leaveChannel(`lobby.${game.game_code}`);
        };
    }, [game ? game.game_code : null]);

    return (
        <AuthenticatedLayout
            auth={auth}
            header={<h2 className="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Lobby Page</h2>}
        >
            <Head title="Lobby" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                            Welcome to the Lobby!
                            <p>Currently logged in as: {auth.user.name}</p>

                            {game && ( // Check if game prop exists before displaying
                                <div className="mt-4 p-4 border rounded-md bg-gray-50">
                                    <h3 className="text-lg font-semibold mb-2">Lobby Details:</h3>
                                    <p><strong>Game Code:</strong> <span className="font-mono text-xl text-indigo-700">{game.game_code}</span></p>
                                    <p><strong>Host:</strong> {game.host.name}</p>

                                    <h4 className="text-md font-semibold mb-2">Connected Users:</h4>
                                    {game.users && game.users.length > 0 ? (
                                        <ul className="list-disc list-inside">
                                            {game.users.map(user => (
                                                <li key={user.id}>
                                                    {user.name} {user.id === game.host_id ? '(Host)' : ''}
                                                </li>
                                            ))}
                                        </ul>
                                    ) : (
                                        <p>No users connected yet (this shouldn't happen if host joins automatically).</p>
                                    )}
                                </div>
                            )}

                            {!game && (
                                <p className="text-red-500 mt-4">Error: Game data not found. Please create a lobby first.</p>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
