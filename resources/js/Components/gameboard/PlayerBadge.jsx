// Komponente, die die Spielernamen, Avatare und Ränge anzeigt
export default function PlayerBadge({ name, position }) {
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
      <div
        className="relative mx-auto"
        style={{ width: 'var(--playername-w)', height: 'var(--playername-h)' }}
      >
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
      <div
        className="relative mx-auto"
        style={{
          width: 'var(--avatar)',
          height: 'var(--avatar)',
        }}
      >
        {/* Avatar des Spielers */}
        <img
          src="/images/icons/player_badge_avatar_circle.svg"
          alt="Avatar Circle"
          className="absolute w-full h-full scale-[0.9] bottom-[-5px] right-[-10px]"
        />
      </div>
      <div>
        {/* Rang des Spielers */}
        <img
          src="/images/ranks/rank_bronze.svg"
          alt="Bronze Rank"
          className="absolute bottom-[-50px] right-[-40px] w-full h-full scale-[0.4]"
        />
      </div>{' '}
    </div>
  );
}
