-- CoreX Challenge Arena shared data update
-- Safe for existing databases: does NOT DROP or recreate `challenges`.
-- Inserts missing challenge IDs and updates matching IDs.
-- Run against the `corex` database.
SET NAMES utf8mb4;
START TRANSACTION;
INSERT INTO `challenges` (
        `challenge_id`,
        `lab_type`,
        `title`,
        `description`,
        `difficulty`,
        `points`,
        `answer_data`,
        `is_active`
    )
VALUES (
        1,
        'logic',
        'Build an AND Circuit',
        'In LogicLab, build a circuit with two inputs (A and B), one AND gate and one output. Generate the truth table and type the output column from top to bottom (rows 00, 01, 10, 11) as four digits with no spaces.',
        'beginner',
        10,
        '{"type":"text","answer":"0001"}',
        1
    ),
    (
        2,
        'logic',
        'Flip the Signal',
        'Build a circuit with one input (A), one NOT gate and one output. Type the output for A = 0 followed by the output for A = 1 as two digits with no spaces.',
        'beginner',
        10,
        '{"type":"text","answer":"10"}',
        1
    ),
    (
        3,
        'logic',
        'Build an OR Circuit',
        'Build a circuit with two inputs (A and B), one OR gate and one output. Type the truth table output column from top to bottom (rows 00, 01, 10, 11) as four digits with no spaces.',
        'beginner',
        10,
        '{"type":"text","answer":"0111"}',
        1
    ),
    (
        4,
        'cipher',
        'The Secret Agent''s Message',
        'Decrypt the Caesar cipher message KHOOR ZRUOG. The message was shifted forward by 3 letters. Enter the original message.',
        'beginner',
        10,
        '{"hint":"Move each letter backwards by 3 positions in the alphabet.","type":"text","answer":"HELLO WORLD","explanation":"A Caesar cipher shifts each letter by a fixed number. Moving KHOOR ZRUOG backwards by 3 gives HELLO WORLD."}',
        1
    ),
    (
        5,
        'cipher',
        'The Escape Room',
        'Decrypt the Caesar cipher message WKH GRRU LV RSHQ. The message was shifted forward by 3 letters. Preserve the spaces between words.',
        'intermediate',
        20,
        '{"hint":"Move each letter backwards by 3 and keep the word spacing.","type":"text","answer":"THE DOOR IS OPEN","explanation":"Shifting each letter in WKH GRRU LV RSHQ backwards by 3 reveals THE DOOR IS OPEN."}',
        1
    ),
    (
        6,
        'cipher',
        'The Hidden Message',
        'Decrypt the substitution cipher message ITSSG. The cipher alphabet is QWERTYUIOPASDFGHJKLZXCVBNM, corresponding to the normal alphabet ABCDEFGHIJKLMNOPQRSTUVWXYZ.',
        'beginner',
        10,
        '{"hint":"Use the cipher alphabet to map each encrypted letter back to its normal letter.","type":"text","answer":"HELLO","explanation":"Using the inverse substitution mapping, ITSSG decrypts to HELLO."}',
        1
    ),
    (
        7,
        'algorithm',
        'Basic Calculation',
        'Calculate 3 * 4 + 2 using normal arithmetic precedence.',
        'beginner',
        10,
        '{"type":"text","answer":"14"}',
        1
    ),
    (
        8,
        'algorithm',
        'Loop Counter',
        'A loop runs from i = 1 to i = 5 inclusive. How many times does it execute?',
        'intermediate',
        20,
        '{"type":"text","answer":"5"}',
        1
    ),
    (
        9,
        'algorithm',
        'Factorial Challenge',
        'Calculate the factorial of 5.',
        'advanced',
        30,
        '{"type":"text","answer":"120"}',
        1
    ),
    (
        10,
        'logic',
        'NAND from Basic Gates',
        'Build a NAND function using only an AND gate followed by a NOT gate (two inputs A and B, one output). Type the truth table output column from top to bottom (rows 00, 01, 10, 11) as four digits with no spaces.',
        'intermediate',
        20,
        '{"type":"text","answer":"1110"}',
        1
    ),
    (
        11,
        'logic',
        'Exclusive OR',
        'Build an exclusive OR (output is 1 only when A and B differ) using only AND, OR and NOT gates. Type the truth table output column from top to bottom (rows 00, 01, 10, 11) as four digits with no spaces.',
        'intermediate',
        20,
        '{"type":"text","answer":"0110"}',
        1
    ),
    (
        12,
        'logic',
        'Majority Vote',
        'Build a circuit with three inputs (A, B and C) whose output is 1 when at least two inputs are 1. Type the truth table output column from top to bottom (rows 000 to 111) as eight digits with no spaces.',
        'intermediate',
        20,
        '{"type":"text","answer":"00010111"}',
        1
    ),
    (
        13,
        'logic',
        'Half Adder',
        'Build a half adder with inputs A and B and two outputs. Output Q1 is the sum (1 when A and B differ) and output Q2 is the carry (1 only when both are 1). Add the outputs in that order. Type the Q1 column from top to bottom followed by the Q2 column from top to bottom (rows 00, 01, 10, 11) as eight digits with no spaces.',
        'advanced',
        30,
        '{"type":"text","answer":"01100001"}',
        1
    ),
    (
        14,
        'logic',
        '2-to-1 Selector',
        'Build a selector with three inputs (A, B and C) and one output. When C = 0 the output equals A, and when C = 1 the output equals B. Type the truth table output column from top to bottom (rows 000 to 111) as eight digits with no spaces.',
        'advanced',
        30,
        '{"type":"text","answer":"00011011"}',
        1
    ),
    (
        15,
        'cipher',
        'The Secret Warning',
        'Decrypt the substitution cipher message QZZQET QZ RQVS. The cipher alphabet is QWERTYUIOPASDFGHJKLZXCVBNM, corresponding to the normal alphabet ABCDEFGHIJKLMNOPQRSTUVWXYZ.',
        'intermediate',
        20,
        '{"hint":"Reverse the substitution mapping for each letter and preserve the spaces.","type":"text","answer":"ATTACK AT DAWN","explanation":"Applying the inverse substitution mapping reveals ATTACK AT DAWN."}',
        1
    ),
    (
        16,
        'cipher',
        'The Computer''s Language',
        'Convert the 8-bit binary ASCII groups 01001000 01001001 into text. Enter the decoded characters.',
        'beginner',
        10,
        '{"hint":"Each 8-bit group represents one character.","type":"binary_to_text","answer":"HI","explanation":"01001000 is H and 01001001 is I."}',
        1
    ),
    (
        17,
        'cipher',
        'The Digital Messenger',
        'Convert the text OK into 8-bit ASCII binary. Enter the two 8-bit binary groups separated by one space.',
        'intermediate',
        20,
        '{"hint":"Convert each character separately into its 8-bit ASCII value.","type":"text","answer":"01001111 01001011","explanation":"O is 01001111 and K is 01001011, so OK becomes 01001111 01001011."}',
        1
    ),
    (
        18,
        'algolab',
        'Single Swap Bubble Check',
        'Run Bubble Sort on the array [1, 3, 2, 4] in ascending order. Type the total number of swaps performed as a single digit.',
        'beginner',
        10,
        '{"type":"text","answer":"1"}',
        1
    ),
    (
        19,
        'algolab',
        'Binary Search Midpoint',
        'Run Binary Search for target 18 on the sorted array [4, 11, 18, 23, 42, 57]. Type the 0-based index where 18 is found as a single digit.',
        'beginner',
        10,
        '{"type":"text","answer":"2"}',
        1
    ),
    (
        20,
        'algolab',
        'Selection Sort First Pass',
        'In Selection Sort (ascending) on [29, 10, 14, 37, 13], what value is placed at index 0 after the first pass? Type the number with no spaces.',
        'beginner',
        10,
        '{"type":"text","answer":"10"}',
        1
    ),
    (
        21,
        'algolab',
        'First Duplicate Index',
        'Run Binary Search to find the index of the first occurrence of 15 in the sorted array [5, 10, 15, 15, 15, 20]. Type the index as a single digit.',
        'intermediate',
        20,
        '{"type":"text","answer":"2"}',
        1
    ),
    (
        22,
        'algolab',
        'Insertion Shifts Count',
        'Run Insertion Sort (ascending) on [2, 5, 8, 3, 10]. Type how many right-shifts are needed to insert 3 into its sorted position.',
        'intermediate',
        20,
        '{"type":"text","answer":"2"}',
        1
    ),
    (
        23,
        'algolab',
        'Shortest Path Cost',
        'Find the minimum total path cost from node A to node D given edges A->B (4), A->C (2), B->D (5), and C->D (3). Type the total cost as a number.',
        'intermediate',
        20,
        '{"type":"text","answer":"5"}',
        1
    ),
    (
        24,
        'algolab',
        'QuickSort Final Pivot Position',
        'Partition [38, 27, 43, 3, 9, 10] in ascending order using the last element (10) as the pivot. Type the final 0-based index of pivot 10.',
        'advanced',
        30,
        '{"type":"text","answer":"1"}',
        1
    ),
    (
        25,
        'algolab',
        'Merge Sort Split Depth',
        'For an array of length 8 sorted with Merge Sort, how many recursive split levels occur from the full array down to single-element subarrays? Type the number.',
        'advanced',
        30,
        '{"type":"text","answer":"3"}',
        1
    ) ON DUPLICATE KEY
UPDATE `lab_type` =
VALUES(`lab_type`),
    `title` =
VALUES(`title`),
    `description` =
VALUES(`description`),
    `difficulty` =
VALUES(`difficulty`),
    `points` =
VALUES(`points`),
    `answer_data` =
VALUES(`answer_data`),
    `is_active` =
VALUES(`is_active`);
-- Shared Challenge Arena achievement definitions
-- Safe: updates existing definitions or inserts missing ones.
-- Does not delete tables or user-earned achievements.
INSERT INTO `achievements` (
        `achievement_id`,
        `name`,
        `description`,
        `criteria`
    )
VALUES (
        1,
        'First Challenge Completed',
        'Awarded for completing your first challenge correctly.',
        'Complete 1 challenge correctly.'
    ),
    (
        2,
        'Century Club',
        'Awarded for earning 100 points.',
        'Earn at least 100 total points.'
    ),
    (
        3,
        'Challenge Master',
        'Awarded for getting 5 correct answers.',
        'Get 5 correct answers.'
    ),
    (
        4,
        'Challenge Champion',
        'Awarded for earning 500 points.',
        'Earn at least 500 total points.'
    ) ON DUPLICATE KEY
UPDATE `name` =
VALUES(`name`),
    `description` =
VALUES(`description`),
    `criteria` =
VALUES(`criteria`);
COMMIT;