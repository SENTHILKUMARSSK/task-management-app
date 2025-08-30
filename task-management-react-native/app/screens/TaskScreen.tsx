// app/screens/TaskScreen.tsx
import React, { useState } from 'react';
import { View, Text, Button, TextInput, FlatList, TouchableOpacity } from 'react-native';
import axios from 'axios';

const TaskScreen = () => {
  const [tasks, setTasks] = useState([]);
  const [taskTitle, setTaskTitle] = useState('');

  const fetchTasks = async () => {
    try {
      const token = await AsyncStorage.getItem('userToken');
      const response = await axios.get('http://127.0.0.1:8000/api/tasks', {
        headers: { Authorization: `Bearer ${token}` },
      });
      setTasks(response.data);
    } catch (error) {
      console.error(error);
      alert('Failed to fetch tasks');
    }
  };

  const addTask = async () => {
    try {
      const token = await AsyncStorage.getItem('userToken');
      const response = await axios.post(
        'http://127.0.0.1:8000/api/tasks',
        { title: taskTitle },
        { headers: { Authorization: `Bearer ${token}` } }
      );
      setTaskTitle('');
      fetchTasks();
    } catch (error) {
      console.error(error);
      alert('Failed to add task');
    }
  };

  return (
    <View style={{ flex: 1, justifyContent: 'center', padding: 20 }}>
      <TextInput
        value={taskTitle}
        onChangeText={setTaskTitle}
        placeholder="Enter task title"
        style={{
          height: 40,
          borderColor: 'gray',
          borderWidth: 1,
          marginBottom: 10,
          paddingLeft: 8,
        }}
      />
      <Button title="Add Task" onPress={addTask} />
      <FlatList
        data={tasks}
        keyExtractor={(item) => item.id.toString()}
        renderItem={({ item }) => (
          <TouchableOpacity onPress={() => {}}>
            <View style={{ marginVertical: 10 }}>
              <Text>{item.title}</Text>
              <Text>{item.status}</Text>
            </View>
          </TouchableOpacity>
        )}
      />
    </View>
  );
};

export default TaskScreen;
