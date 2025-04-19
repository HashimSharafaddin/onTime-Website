<?php



class QueryBuilder {

    public static function getClassMembersQuery($classID) { // Removed 'string' type hint

        $query = " SELECT * FROM (   
              SELECT
                  s.student_id,
                  s.student_acadimic_no,
                  st.std_name AS student_name,
                  c.id AS class_id,
                  c.subject_id,
                  SUM(CASE
                      WHEN la.student_id IS NOT NULL THEN 1
                      WHEN EXISTS (
                          SELECT 1
                          FROM tbl_excuses ex
                          WHERE ex.student_id = s.student_id
                            AND ex.lec_code = l.lec_code
                            AND ex.approve_flag = 1
                      ) THEN 0 -- Not absent if there's an approved excuse
                      ELSE 0 -- Not present in this case, so doesn't contribute to present_count
                  END) AS present_count,
                  SUM(CASE
                      WHEN la.student_id IS NULL AND NOT EXISTS (
                          SELECT 1
                          FROM tbl_excuses ex WHERE ex.student_id = s.student_id  AND ex.lec_code = l.lec_code  AND ex.approve_flag = 1
                      ) THEN 1
                      ELSE 0
                  END) AS absent_count,
                  SUM(CASE
                      WHEN EXISTS (
                        SELECT 1  FROM tbl_excuses ex
                        WHERE ex.student_id = s.student_id  AND ex.lec_code = l.lec_code  AND ex.approve_flag = 1
                      ) THEN 1
                      ELSE 0
                  END) AS excuse_count
              FROM tbl_class_students s
              JOIN tbl_class c ON c.id = s.class_id
              JOIN tbl_lectures l ON l.class_id = c.id
              LEFT JOIN tbl_lecture_dtl la ON la.student_id = s.student_id AND la.lec_code = l.lec_code
              JOIN tbl_student st ON st.id = s.student_id
              GROUP BY
                  s.student_id,
                  s.student_acadimic_no,
                  st.std_name,
                  c.id,
                  c.subject_id
                ) AS sub WHERE class_id = '".$classID. "'";

        return $query;
    }


}




$absentLimitQuery = "
            SELECT
             CASE WHEN absent_percent <= 25  THEN 1 ELSE 0  END AS is_active_status , student_id, subject_id, sbj_code,
             student_acadimic_no, class_id,  lecture_count, absent_count, absent_percent
             FROM (  
                 SELECT
                 s.student_id,
                 s.student_acadimic_no,
                 c.id AS class_id,
                 c.subject_id,
                 c.lecture_count,
                 sbj.sbj_code,
                  SUM(CASE
                      WHEN la.student_id IS NOT NULL THEN 1
                      WHEN EXISTS (SELECT 1 FROM tbl_excuses ex  WHERE ex.student_id = s.student_id   AND ex.lec_code = l.lec_code  AND ex.approve_flag = 1 )
                      THEN 0 ELSE 0  END) AS present_count,
                  SUM(CASE WHEN la.student_id IS NULL AND NOT EXISTS (
                          SELECT 1 FROM tbl_excuses ex WHERE ex.student_id = s.student_id AND ex.lec_code = l.lec_code AND ex.approve_flag = 1
                      ) THEN 1 ELSE 0  END) AS absent_count,
                  SUM(CASE
                      WHEN EXISTS (SELECT 1  FROM tbl_excuses ex  WHERE ex.student_id = s.student_id  AND ex.lec_code = l.lec_code  AND ex.approve_flag = 1)
                      THEN 1   ELSE 0 END) AS excuse_count,
                  ((SUM(CASE
                      WHEN la.student_id IS NULL AND NOT EXISTS (
                          SELECT 1 FROM tbl_excuses ex WHERE ex.student_id = s.student_id AND ex.lec_code = l.lec_code AND ex.approve_flag = 1
                     ) THEN 1 ELSE 0 END) / c.lecture_count) * 100) AS absent_percent
                       FROM tbl_class_students s
                       JOIN tbl_class c ON c.id = s.class_id
                       JOIN tbl_lectures l ON l.class_id = c.id
                       LEFT JOIN tbl_lecture_dtl la ON la.student_id = s.student_id AND la.lec_code = l.lec_code
                       JOIN tbl_subject sbj ON sbj.id = c.subject_id
                       GROUP BY s.student_id, s.student_acadimic_no, c.id, c.subject_id,   sbj.sbj_code ) AS sub
";
//WHERE student_id = 'value' AND class_id = 'value' AND subject_id = 'value'
















// LEcture students query
//  $m_query = "SELECT distinct
//                 l.lec_code,
//                 l.lec_date,
//                 c.classroom_no,
//                 c.subject_id,
//                 (SELECT sbj_code FROM    tbl_subject WHERE    id = c.subject_id) sbj_code,
//                 (SELECT       sbj_name    FROM  tbl_subject    WHERE id = c.subject_id) sbj_name,
//                 s.student_id,
//                 s.student_acadimic_no,
//                 (SELECT std_name FROM tbl_student WHERE id = s.student_id) student_name,
//                 CASE WHEN la.student_id IS NOT NULL THEN '1' ELSE '0' END AS present_flag
//              FROM tbl_class_students s
//              JOIN tbl_class c ON c.id = s.class_id
//              JOIN tbl_lectures l ON  l.class_id = c.id
//              LEFT JOIN tbl_lecture_dtl la
//              ON  s.student_id = la.student_id AND l.lec_code = la.lec_code
//              WHERE l.lec_code = '".$lec_code."'";



/////////////////////////////////////////////////////////////////////////////////


// student report

//
//                                        // Query
//                                        $sql = "SELECT * FROM (
//                             SELECT
//                                 s.student_id,
//                                 s.student_acadimic_no,
//                                 st.std_name AS student_name,
//                                 c.id AS class_id,
//                                 c.subject_id,
//                                 sbj.sbj_code,
//                                 sbj.sbj_name,
//                                 COUNT(CASE WHEN la.student_id IS NOT NULL THEN 1 END) AS present_count,
//                                 COUNT(CASE WHEN la.student_id IS NULL THEN 1 END) AS absent_count
//                             FROM tbl_class_students s
//                             JOIN tbl_class c ON c.id = s.class_id
//                             JOIN tbl_lectures l ON l.class_id = c.id
//                             LEFT JOIN tbl_lecture_dtl la ON la.student_id = s.student_id AND la.lec_code = l.lec_code
//                             JOIN tbl_student st ON st.id = s.student_id
//                             JOIN tbl_subject sbj ON sbj.id = c.subject_id
//                             GROUP BY
//                                 s.student_id,
//                                 s.student_acadimic_no,
//                                 st.std_name,
//                                 c.id,
//                                 c.subject_id,
//                                 sbj.sbj_code,
//                                 sbj.sbj_name
//                         ) AS sub
//                         WHERE student_id = '".$id."'
//                        ORDER BY student_id, class_id";



// class students




?>











