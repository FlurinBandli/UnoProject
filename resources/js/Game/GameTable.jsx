import { useState } from "react";
import PlayerHand from "./PlayerHand";
import CenterPile from "./CenterPile";

export default function GameTable() {
    const [centerCard, setCenterCard] = useState({
        id: 1,
        image: "/images/uno_front.png",
    });
    return (
        <div className="flex flex-col justify-center items-center h-screen">
            <div className="relative w-[600] h-[500] grid grid-cols-3 grid-rows-3 gap-4">
                <div className="flex justify-center items-start row-start-1 col-start-2 pb-20">
                    <PlayerHand position="top" />
                </div>
                <div
                    className="flex justify-center items-center row-start-2 col-start-3"
                    style={{ transform: "rotate(270deg)" }}
                >
                    <PlayerHand position="right" />
                </div>
                <div
                    className="flex justify-center items-center row-start-2 col-start-1"
                    style={{ transform: "rotate(90deg)" }}
                >
                    <PlayerHand position="left" />
                </div>
                <div className="flex justify-center items-start row-start-3 col-start-2 pt-20">
                    <PlayerHand position="bottom" />
                </div>
                <div className="absolute top-[40%] left-[40%] rotate-45">
                    <img
                        src="/images/uno_back.png"
                        className="w-[62.28px] h-[94.78px]"
                    />
                </div>
                <div className="absolute top-[55%] left-[55%]"></div>
                <CenterPile topCard={centerCard} />
            </div>
        </div>
    );
}
