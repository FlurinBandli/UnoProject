// Komponente, die die Spielernamen, Avatare und Ränge anzeigt
export default function PlayerBadge({ name, position, player }) {
  // Definiert die Positionen der vier Spieler
  const badgePositions = {
    bottom: 'bottom-[2rem] left-[-33rem] -translate-x-1/2',
    right: 'bottom-[-14rem] right-[13rem] translate-x-1/2',
    top: 'top-[1rem] right-[-23rem] -translate-x-1/2',
    left: 'top-[-14rem] left-[4rem] translate-x-1/2',
  };
  return (
    <div className={`absolute text-center ${badgePositions[position]}`}>
      {/* Name des Spielers */}
      <div className="relative w-[126px] h-[32px] mx-auto">
        <img
          src="/images/icons/player_badge_name.svg"
          alt="Player Avatar"
          className="object-cover w-full h-full whitespace-nowrap"
        />{' '}
        <div
          className=" absolute inset-0 text-white text-[20px] mx-[5px] font-extrabold tracking-normal text-center overflow-hidden text-ellipsis whitespace-nowrap"
          title={name}
        >
          {name}
        </div>
      </div>
      <div className="relative w-[100px] h-[100px] mx-auto">
        {/* Avatar des Spielers */}
        <img
          src={player?.avatar_url || '/images/avatar.png'}
          alt="Avatar Circle"
          className="absolute w-full h-full scale-[0.9] rounded-full object-cover"
        />
      </div>
      <div>
        {/* Rang des Spielers */}
        <img
          src="/images/ranks/rank_bronze.svg"
          alt="Bronze Rank"
          className="absolute bottom-[-60px] right-[-40px] w-full h-full scale-[0.4]"
        />
      </div>{' '}
    </div>
  );
}
