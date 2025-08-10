import { Link, Head } from '@inertiajs/react';
import { useState } from 'react';
import Navbar from '@/Components/Navbar';
import JoinLobbyModal from '@/Components/JoinLobbyModal';
import JoinLobbyButton from '@/Components/JoinLobbyButton';
import CreateLobbyModal from '@/Components/CreateLobbyModal';
import CreateLobbyButton from '@/Components/CreateLobbyButton';

export default function Welcome(home, props) {
    const [showCreate, setShowCreate] = useState(false);
    const [showJoin, setShowJoin] = useState(false);

    return (
        <>
            <Navbar title="Home" variant='welcome' />

            <div className="relative w-screen h-screen bg-cover bg-center text-white font-[Object Sans] overflow-hidden" style={{ backgroundImage: 'url("/images/BG_dark.png")' }}>

            {/* Main Content */}
            <div className='absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-[40%] flex flex-col items-center gap-0 z-20'>



                {/* Buttons */}
                <div className='flex gap-8'>
                    <button >
                        <img
                            src='/images/create-lobby.png'
                            alt='Welcome'
                            className='w-[130px] h-39% hover:scale-105 transition-transform'
                        />
                    </button>

                </div>
            </div>

            </div>
        </>
    );
}
