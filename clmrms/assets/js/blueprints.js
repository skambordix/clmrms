/* =====================================================================
   BLUEPRINTS  -  floor plans for rooms that need a custom layout
   ---------------------------------------------------------------------
   Rooms without an entry here use an automatic layout:
     - Laboratory -> classroom layout (instructor PC, TV, door, rows of 4 | 3)
     - Library / Office -> neat grid of computer sets
   When you send the exact building format, add one entry per room here.
   The key is the ROOM ID shown in the Admin > Rooms list (e.g. "7").

   BLUEPRINTS["7"] = {
     aspect: 1.6,                 // width / height of the drawing
     image:  "../assets/blueprints/library.png",   // optional background image
     fixtures: [                  // walls, doors, counters, tables ... (percent units)
       { label: "Entrance", x: 40, y: 92, w: 20, h: 8, kind: "door" },
       { label: "Counter",  x: 5,  y: 5,  w: 30, h: 10, kind: "desk" }
     ],
     seats: [                     // one per computer set: pc = its number
       { pc: 1, x: 10, y: 30, w: 8, h: 10 },
       { pc: 2, x: 20, y: 30, w: 8, h: 10 }
     ]
   };
   x, y, w, h are percentages (0-100) of the drawing, measured from the
   top-left corner. Computers not listed in "seats" still appear below the
   plan under "Not on the plan yet", so nothing is ever hidden.
   ===================================================================== */
const BLUEPRINTS = {};
