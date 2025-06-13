import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router, useForm  } from '@inertiajs/react';
import { useState, useEffect  } from 'react';

export default function Home({ auth, flash }) {
    const [joinCode, setJoinCode] = useState('');

    // Create Form
    const { data, setData, post, processing, errors } = useForm({
        lobbyName: '',
        maxPlayers: 4,
    });

    // Join Form
    const { data: joinData, setData: setJoinData, post: postJoin, processing: joinProcessing, errors: joinErrors } = useForm({
        game_code: '',
    });

    const createLobby = (e) => {
        e.preventDefault();
        post(route('lobby.store'), data);
    };

    useEffect(() => {}, [flash]);

    const joinLobby = (e) => {
        e.preventDefault();
        // if (joinCode.length !== 6) {
        //     alert('Game code must be 6 characters long.');
        //     return;
        // }

        postJoin(route('lobby.join'), joinData);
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

                            {auth.user && ( // Check if user exists before accessing name
                                <p>Welcome, {auth.user.name}!</p>
                            )}

                            {/* Show error messages */}
                            {flash?.error && (
                                <div className="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                                    <strong className="font-bold">Error!</strong>
                                    <span className="block sm:inline ml-2">{flash.error}</span>
                                </div>
                            )}

                            <form onSubmit={createLobby}>
                                <div className="flex items-center space-x-4">
                                    <div className="flex-1">
                                        <label htmlFor="lobbyName" className="block text-sm font-medium text-gray-700">Lobby Name</label>
                                        <input
                                            id="lobbyName"
                                            type="text"
                                            value={data.lobbyName}
                                            onChange={(e) => setData('lobbyName', e.target.value)}
                                            placeholder="Enter lobby name"
                                            required
                                            className="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full"
                                        />
                                        {errors.lobbyName && <div className="text-red-500 text-sm mt-1">{errors.lobbyName}</div>}
                                    </div>

                                    <div className="w-32">
                                        <label htmlFor="maxPlayers" className="block text-sm font-medium text-gray-700">Max Players</label>
                                        <input
                                            id="maxPlayers"
                                            type="number"
                                            value={data.maxPlayers}
                                            onChange={(e) => setData('maxPlayers', e.target.value)}
                                            min="2"
                                            max="16"
                                            required
                                            className="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full"
                                        />
                                        {errors.maxPlayers && <div className="text-red-500 text-sm mt-1">{errors.maxPlayers}</div>}
                                    </div>

                                    <button
                                        type="submit"
                                        disabled={processing}
                                        className="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 h-10"
                                    >
                                        Create Lobby
                                    </button>
                                </div>
                                {errors.lobbyName && <div className="text-red-500 text-sm mt-1">{errors.lobbyName}</div>}
                            </form>

                            <form onSubmit={joinLobby} className="flex-1 flex flex-col sm:flex-row gap-2">
                                <div className="flex-1">
                                    <input
                                        type="number"
                                        value={joinData.game_code}
                                        onChange={(e) => setJoinData('game_code', e.target.value)}
                                        maxLength="6"
                                        placeholder="Enter game code"
                                        className="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    />
                                    {joinErrors.game_code && <div className="text-red-500 text-sm mt-1">{joinErrors.game_code}</div>}
                                </div>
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
