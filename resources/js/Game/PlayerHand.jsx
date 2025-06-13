import Card from "./Card";

export default function PlayerHand({ position }) {
    const cards = Array(7).fill({ id: 1, image: "/images/uno_front.png" });

    return (
        <div className="flex">
            {cards.map((card, index) => (
                <div className="-ml-10">
                    <Card
                        key={index}
                        image={card.image}
                        isFaceup={position === "bottom"}
                    />
                </div>
            ))}
        </div>
    );
}
