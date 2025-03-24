import Card from "./Card";

export default function PlayerHand({ position }) {
    const cards = Array(7).fill({ id: 1, image: "/images/uno_front.png" });

    return (
        <div className="flex -ml-10">
            {cards.map((card, index) => (
                <Card
                    key={index}
                    image={card.image}
                    isFaceup={position === "bottom"}
                    className="-ml-8"
                />
            ))}
        </div>
    );
}
