USE corex;
INSERT INTO challenges (
        lab_type,
        title,
        description,
        difficulty,
        points,
        answer_data,
        is_active
    )
VALUES -- LOGICLAB
    (
        'logic',
        'Complete the Number Pattern',
        'Find the next number: 2, 4, 6, 8, ?',
        'beginner',
        10,
        '{"type":"text","answer":"10"}',
        1
    ),
    (
        'logic',
        'Find the Shortest Person',
        'A is taller than B. B is taller than C. Who is the shortest?',
        'intermediate',
        20,
        '{"type":"text","answer":"C"}',
        1
    ),
    (
        'logic',
        'Calendar Challenge',
        'If today is Tuesday, what day will it be in 10 days?',
        'advanced',
        30,
        '{"type":"text","answer":"Friday"}',
        1
    ),
    -- CIPHERLAB
    (
        'cipher',
        'Caesar Cipher',
        'Encrypt CAT using a Caesar cipher with a shift of 1.',
        'beginner',
        10,
        '{"type":"text","answer":"DBU"}',
        1
    ),
    (
        'cipher',
        'Reverse the Message',
        'Decrypt this reversed message: XEROC. What is the original word?',
        'intermediate',
        20,
        '{"type":"text","answer":"COREX"}',
        1
    ),
    (
        'cipher',
        'Binary Character',
        'Convert the binary value 01000011 into its ASCII character.',
        'advanced',
        30,
        '{"type":"text","answer":"C"}',
        1
    ),
    -- ALGOLAB
    (
        'algorithm',
        'Basic Calculation',
        'Calculate 3 * 4 + 2 using normal arithmetic precedence.',
        'beginner',
        10,
        '{"type":"text","answer":"14"}',
        1
    ),
    (
        'algorithm',
        'Loop Counter',
        'A loop runs from i = 1 to i = 5 inclusive. How many times does it execute?',
        'intermediate',
        20,
        '{"type":"text","answer":"5"}',
        1
    ),
    (
        'algorithm',
        'Factorial Challenge',
        'Calculate the factorial of 5.',
        'advanced',
        30,
        '{"type":"text","answer":"120"}',
        1
    );