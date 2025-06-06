import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import React, { useEffect, useState } from 'react';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Receive the 'game' prop in addition to 'auth'
export default function Lobby({ auth, game: initialGame, flash }) {
    const [game, setGame] = useState(initialGame);
    const [presentUsers, setPresentUsers] = useState([]);

    useEffect(() => {
        // Initialize Echo only if game data is available
        if (!initialGame || !initialGame.game_code) {
            console.warn("Lobby.jsx: game or game code not found");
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

        // Listen for events on the specific lobby channel
        const lobbyChannel = echo.join(`lobby.${initialGame.game_code}`)

        // Event to handle successful subscription
        lobbyChannel.here((users) => {

            console.log('Currently present users:', users);
            setPresentUsers(users);

            setGame(prevGame => ({
                ...prevGame,
                users: users.map(u => ({ id: u.id, name: u.name }))
            }));
        })

        // Event to handle user successfully joining the channel
        lobbyChannel.joining((user) => {
            console.log('User joined presence:', user.name);
            setPresentUsers(prevUsers => [...prevUsers, user]);
            setGame(prevGame => ({
                ...prevGame,
                users: [...(prevGame.users || []), { id: user.id, name: user.name }]
            }));
        })

        // Event to handle user leaving/disconecting the channel
        lobbyChannel.leaving((user) => {
            console.log('User leaving presence:', user.name);
            setPresentUsers(prevUsers => prevUsers.filter(u => u.id !== user.id));
            setGame(prevGame => ({
                ...prevGame,
                users: (prevGame.users || []).filter(u => u.id !== user.id)
            }));
        })

        // Event to handle authorization errors or other channel errors
        lobbyChannel.error((error) => {
            console.error('Lobby Presence Channel Error:', error);
            if (error.status === 403) {
                alert("You are not authorized to join this lobby.");
                router.visit(route('home'));
            }
        });

        // Event to handle a user getting kicked
        lobbyChannel.listen('.UserKickedFromLobby', (e) => {
            console.log('UserKickedFromLobby event received:', e);
            const kickedUserId = e.kicked_user_id;

            setPresentUsers(prevUsers => prevUsers.filter(user => user.id !== kickedUserId));

            setGame(prevGame => ({
                ...prevGame,
                users: (prevGame.users || []).filter(user => user.id !== kickedUserId)
            }));

            if (auth.user.id === kickedUserId) {
                alert(`You have been kicked from the lobby by the host.`);
                router.visit(route('home'));
            }
        });

        return () => {
            echo.leave(`lobby.${initialGame.game_code}`);
            console.log(`Lobby.jsx: Left presence channel lobby.${initialGame.game_code}`);
        };
    }, [initialGame ? initialGame.game_code : null]);

    useEffect(() => {}, [flash]);

    const handleLeaveLobby = () => {
        if (game && confirm('Are you sure you want to leave this lobby?')) {
            console.log(game.game_code);
            router.post(route('lobby.leave', game.game_code));
        }
    };

    const handleKickPlayer = (userIdToKick, userNameToKick) => {
        if (confirm(`Are you sure you want to kick ${userNameToKick} from the lobby?`)) {
            router.post(route('lobby.kick', { game: game.game_code, userToKick: userIdToKick }));
        }
    };

    const isHost = auth.user.id === game?.host_id;

    const displayedUsers = presentUsers.map(pUser => {
        const gameUser = game?.users.find(u => u.id === pUser.id);
        return {
            id: pUser.id,
            name: pUser.name,
            isHost: pUser.id === game?.host_id
        };
    });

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
                            {/* Show error messages */}
                            {flash?.error && (
                                <div className="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                                    <strong className="font-bold">Error!</strong>
                                    <span className="block sm:inline ml-2">{flash.error}</span>
                                </div>
                            )}

                            Welcome to the Lobby!
                            <p>Currently logged in as: {auth.user.name}</p>

                            {game && ( // Check if game prop exists before displaying
                                <div className="mt-4 p-4 border rounded-md bg-gray-50">
                                    <h3 className="text-lg font-semibold mb-2">Lobby Details:</h3>
                                    <p><strong>Lobby Name:</strong> <span className="font-bold text-indigo-800">{game.name}</span></p>
                                    <p><strong>Game Code:</strong> <span className="font-mono text-xl text-indigo-700">{game.game_code}</span></p>
                                    <p><strong>Host:</strong> {game.host.name}</p>
                                    <p><strong>Max Players:</strong> {game.max_players}</p>

                                    <h4 className="text-md font-semibold mb-2">Connected Users:</h4>
                                    {displayedUsers && displayedUsers.length > 0 ? (
                                        <ul className="list-disc list-inside">
                                            {displayedUsers.map(user => (
                                                <li key={user.id}>
                                                    <span>
                                                        {user.name} {user.id === game.host_id ? '(Host)' : ''}
                                                    </span>
                                                    {isHost && user.id !== auth.user.id && (
                                                        <button
                                                            onClick={() => handleKickPlayer(user.id, user.name)}
                                                            className="ml-4 px-3 py-1 bg-red-500 text-white text-xs rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                                                        >
                                                            Kick
                                                        </button>
                                                    )}
                                                </li>
                                            ))}
                                        </ul>
                                    ) : (
                                        <p>No users currently connected</p>
                                    )}

                                    <div className="mt-4">
                                        <button
                                            onClick={handleLeaveLobby}
                                            className="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                        >
                                            {isHost ? 'Close Lobby' : 'Leave Lobby'}
                                        </button>
                                    </div>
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
