import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout'; // Import the correct layout component
import { Head } from '@inertiajs/react';
import { router } from '@inertiajs/react';
import { useState } from 'react';

export default function Home({ auth }) {
    const [joinCode, setJoinCode] = useState('');

    const createLobby = () => {
        router.post(route('lobby.store'));
    };

    const joinLobby = (e) => {
        e.preventDefault();

        // Validate on the frontend (optional, backend will do it too)
        if (joinCode.length !== 6) {
            alert('Game code must be 6 characters long.');
            return;
        }

        router.post(route('lobby.join'), { game_code: joinCode });
    };

    return (
        <AuthenticatedLayout
            auth={auth}
            header={<h2 className="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Home</h2>}
        >
            <Head title="Home" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                            You're logged in!

                            {auth.user && ( // Check if user exists before accessing name
                                <p>Welcome, {auth.user.name}!</p>
                            )}

                            <div className="mt-6">
                                <button
                                    onClick={createLobby}
                                    className="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                >
                                    Create Lobby
                                </button>
                            </div>

                            <form onSubmit={joinLobby} className="flex-1 flex flex-col sm:flex-row gap-2">
                                <input
                                    type="number"
                                    value={joinCode}
                                    onChange={(e) => setJoinCode(e.target.value)}
                                    maxLength="6"
                                    placeholder="Enter game code"
                                    className="flex-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                />
                                <button
                                    type="submit"
                                    className="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                >
                                    Join Lobby
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
